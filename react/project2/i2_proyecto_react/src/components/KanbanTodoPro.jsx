import { useEffect, useMemo, useRef, useState } from "react";
import { styles } from "../styles/kanbanStyles";

import { DndContext, DragOverlay, PointerSensor, useSensor, useSensors, useDroppable } from "@dnd-kit/core";
import {
  SortableContext,
  arrayMove,
  rectSortingStrategy,
  useSortable,
} from "@dnd-kit/sortable";
import { CSS } from "@dnd-kit/utilities";

const STORAGE_KEY = "kanban_todo_pro_v1";

const COLUMNS = [
  { id: "todo", title: "Pendiente" },
  { id: "doing", title: "En progreso" },
  { id: "done", title: "Hecho" },
];

function nowIso() {
  return new Date().toISOString();
}

function safeUUID() {
  // crypto.randomUUID está en navegadores modernos; si fallara, fallback:
  if (typeof crypto !== "undefined" && crypto.randomUUID) return crypto.randomUUID();
  return Math.random().toString(16).slice(2) + Date.now().toString(16);
}

function loadInitialState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return null;
    const parsed = JSON.parse(raw);
    if (!parsed || typeof parsed !== "object") return null;
    if (!parsed.tasksById || !parsed.columnOrder || !parsed.columnTaskIds) return null;
    return parsed;
  } catch {
    return null;
  }
}

function createEmptyState() {
  return {
    columnOrder: COLUMNS.map((c) => c.id),
    columnTaskIds: {
      todo: [],
      doing: [],
      done: [],
    },
    tasksById: {}, // id -> {id, title, createdAt}
  };
}

export default function KanbanTodoPro() {
  const initial = loadInitialState() ?? createEmptyState();

  const [columnOrder, setColumnOrder] = useState(initial.columnOrder);
  const [columnTaskIds, setColumnTaskIds] = useState(initial.columnTaskIds);
  const [tasksById, setTasksById] = useState(initial.tasksById);

  const [newTitle, setNewTitle] = useState("");
  const [search, setSearch] = useState("");

  const [activeId, setActiveId] = useState(null); // id de tarea arrastrada
  const [editingId, setEditingId] = useState(null);
  const [editingText, setEditingText] = useState("");

  const addInputRef = useRef(null);
  const searchRef = useRef(null);

  // Persistencia
  useEffect(() => {
    const snapshot = { columnOrder, columnTaskIds, tasksById };
    localStorage.setItem(STORAGE_KEY, JSON.stringify(snapshot));
  }, [columnOrder, columnTaskIds, tasksById]);

  // Atajos globales: Ctrl/Cmd+K para buscar, Esc para salir/limpiar edición
  useEffect(() => {
    function onKeyDown(e) {
      const isMac = navigator.platform.toLowerCase().includes("mac");
      const modK = (isMac ? e.metaKey : e.ctrlKey) && e.key.toLowerCase() === "k";

      if (modK) {
        e.preventDefault();
        searchRef.current?.focus();
        return;
      }

      if (e.key === "Escape") {
        if (editingId) {
          setEditingId(null);
          setEditingText("");
        } else if (document.activeElement === searchRef.current) {
          setSearch("");
          searchRef.current?.blur();
        } else if (document.activeElement === addInputRef.current) {
          setNewTitle("");
          addInputRef.current?.blur();
        }
      }
    }

    window.addEventListener("keydown", onKeyDown);
    return () => window.removeEventListener("keydown", onKeyDown);
  }, [editingId]);

  const sensors = useSensors(useSensor(PointerSensor, { activationConstraint: { distance: 6 } }));

  const totalTasks = Object.keys(tasksById).length;

  const filteredTasksByColumn = useMemo(() => {
    const q = search.trim().toLowerCase();
    const out = {};

    for (const colId of columnOrder) {
      const ids = columnTaskIds[colId] ?? [];
      if (!q) {
        out[colId] = ids;
      } else {
        out[colId] = ids.filter((id) => tasksById[id]?.title?.toLowerCase().includes(q));
      }
    }
    return out;
  }, [search, columnOrder, columnTaskIds, tasksById]);

  const remaining = useMemo(() => {
    const doneIds = columnTaskIds.done ?? [];
    return totalTasks - doneIds.length;
  }, [totalTasks, columnTaskIds]);

  function addTask(e) {
    e.preventDefault();
    const title = newTitle.trim();
    if (!title) return;

    const id = safeUUID();
    const task = { id, title, createdAt: nowIso() };

    setTasksById((prev) => ({ ...prev, [id]: task }));
    setColumnTaskIds((prev) => ({
      ...prev,
      todo: [id, ...(prev.todo ?? [])],
    }));

    setNewTitle("");
    addInputRef.current?.focus();
  }

  function deleteTask(id) {
    setTasksById((prev) => {
      const copy = { ...prev };
      delete copy[id];
      return copy;
    });

    setColumnTaskIds((prev) => {
      const next = {};
      for (const colId of Object.keys(prev)) {
        next[colId] = (prev[colId] ?? []).filter((x) => x !== id);
      }
      return next;
    });

    if (editingId === id) {
      setEditingId(null);
      setEditingText("");
    }
  }

  function startEdit(id) {
    setEditingId(id);
    setEditingText(tasksById[id]?.title ?? "");
  }

  function saveEdit() {
    const clean = editingText.trim();
    if (!editingId) return;

    if (!clean) {
      // si lo dejan vacío, borramos tarea (más práctico)
      deleteTask(editingId);
      return;
    }

    setTasksById((prev) => ({
      ...prev,
      [editingId]: { ...prev[editingId], title: clean },
    }));
    setEditingId(null);
    setEditingText("");
  }

  function cancelEdit() {
    setEditingId(null);
    setEditingText("");
  }

  // Helpers para DnD
  function findColumnOfTask(taskId) {
    for (const colId of columnOrder) {
      const ids = columnTaskIds[colId] ?? [];
      if (ids.includes(taskId)) return colId;
    }
    return null;
  }

  function onDragStart(event) {
    const { active } = event;
    setActiveId(active.id);
  }

  function onDragCancel() {
    setActiveId(null);
  }

  function onDragEnd(event) {
    const { active, over } = event;
    setActiveId(null);
    if (!over) return;

    const activeTaskId = active.id;
    const overId = over.id;

    // over puede ser: una tarea, o un "droppable" de columna
    const fromCol = findColumnOfTask(activeTaskId);
    if (!fromCol) return;

    const overIsColumn = columnOrder.includes(overId);
    const toCol = overIsColumn ? overId : findColumnOfTask(overId);
    if (!toCol) return;

    if (fromCol === toCol) {
      // Reordenar dentro de misma columna
      const ids = columnTaskIds[fromCol] ?? [];
      const oldIndex = ids.indexOf(activeTaskId);
      const newIndex = overIsColumn ? 0 : ids.indexOf(overId);

      if (oldIndex === -1 || newIndex === -1 || oldIndex === newIndex) return;

      setColumnTaskIds((prev) => ({
        ...prev,
        [fromCol]: arrayMove(prev[fromCol], oldIndex, newIndex),
      }));
      return;
    }

    // Mover entre columnas
    setColumnTaskIds((prev) => {
      const fromIds = [...(prev[fromCol] ?? [])];
      const toIds = [...(prev[toCol] ?? [])];

      const fromIndex = fromIds.indexOf(activeTaskId);
      if (fromIndex === -1) return prev;

      fromIds.splice(fromIndex, 1);

      // si caemos encima de columna vacía/columna, lo ponemos arriba
      if (overIsColumn) {
        toIds.push(activeTaskId);
      } else {
        const overIndex = toIds.indexOf(overId);
        const insertAt = overIndex >= 0 ? overIndex : 0;
        toIds.splice(insertAt, 0, activeTaskId);
      }

      return { ...prev, [fromCol]: fromIds, [toCol]: toIds };
    });
  }

  function resetBoard() {
    localStorage.removeItem(STORAGE_KEY);
    const empty = createEmptyState();
    setColumnOrder(empty.columnOrder);
    setColumnTaskIds(empty.columnTaskIds);
    setTasksById(empty.tasksById);
    setSearch("");
    setNewTitle("");
    setEditingId(null);
    setEditingText("");
  }

  const activeTask = activeId ? tasksById[activeId] : null;

  return (
    <main style={styles.page}>
      <div style={styles.shell}>
        <header style={styles.header}>
          <div>
            <h1 style={styles.title}>📌 Kanban To-do Pro</h1>
            <p style={styles.sub}>
              Pendientes: <b>{remaining}</b> / Total: <b>{totalTasks}</b> — Atajos:{" "}
              <b>Ctrl/Cmd+K</b> buscar, <b>Esc</b> cancelar/limpiar.
            </p>
          </div>

          <div style={styles.controls}>
            <form onSubmit={addTask} style={{ display: "flex", gap: 10, alignItems: "center" }}>
              <input
                ref={addInputRef}
                value={newTitle}
                onChange={(e) => setNewTitle(e.target.value)}
                placeholder="Nueva tarea… (Enter)"
                style={styles.input}
              />
              <button type="submit" style={styles.primary}>
                Añadir
              </button>
            </form>

            <input
              ref={searchRef}
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Buscar… (Ctrl/Cmd+K)"
              style={styles.input}
            />

            <button onClick={resetBoard} style={styles.secondary} title="Borra localStorage">
              Reset
            </button>
          </div>
        </header>

        {editingId && (
          <div style={styles.helper}>
            Editando: <b>{tasksById[editingId]?.title}</b> — Enter guarda, Esc cancela (o borra si vacío).
          </div>
        )}

        <DndContext
          sensors={sensors}
          onDragStart={onDragStart}
          onDragCancel={onDragCancel}
          onDragEnd={onDragEnd}
        >
          <div style={styles.board}>
            {columnOrder.map((colId) => {
              const col = COLUMNS.find((c) => c.id === colId);
              const idsForRender = filteredTasksByColumn[colId] ?? [];
              const countTotalInCol = (columnTaskIds[colId] ?? []).length;

              return (
                <Column
                  key={colId}
                  id={colId}
                  title={col?.title ?? colId}
                  badgeText={`${idsForRender.length}${search.trim() ? ` / ${countTotalInCol}` : ""}`}
                  taskIds={idsForRender}
                  tasksById={tasksById}
                  onDelete={deleteTask}
                  onStartEdit={startEdit}
                  editingId={editingId}
                  editingText={editingText}
                  setEditingText={setEditingText}
                  onSaveEdit={saveEdit}
                  onCancelEdit={cancelEdit}
                />
              );
            })}
          </div>

          <DragOverlay>
            {activeTask ? (
              <div style={styles.overlay}>
                <div style={{ fontWeight: 800, marginBottom: 6 }}>{activeTask.title}</div>
                <div style={{ fontSize: 12, color: "#666" }}>
                  {new Date(activeTask.createdAt).toLocaleString()}
                </div>
              </div>
            ) : null}
          </DragOverlay>
        </DndContext>
      </div>
    </main>
  );
}

function Column({
  id,
  title,
  badgeText,
  taskIds,
  tasksById,
  onDelete,
  onStartEdit,
  editingId,
  editingText,
  setEditingText,
  onSaveEdit,
  onCancelEdit,
}) {

    const { setNodeRef, isOver } = useDroppable({ id });

  return (
      <section
    ref={setNodeRef}
    style={{
      ...styles.column,
      outline: isOver ? "2px solid #111" : "none",
    }}
  >
      {/* Hacemos la columna "droppable" usando su propio id */}
      <div style={styles.columnHeader}>
        <h2 style={styles.columnTitle}>{title}</h2>
        <span style={styles.badge}>{badgeText}</span>
      </div>

      <SortableContext items={taskIds} strategy={rectSortingStrategy}>
        <ul style={styles.list}>
          {taskIds.length === 0 ? (
            <li style={styles.helper}>Arrastra tareas aquí o añade una nueva.</li>
          ) : (
            taskIds.map((taskId) => {
              const task = tasksById[taskId];
              if (!task) return null;

              return (
                <TaskCard
                  key={taskId}
                  id={taskId}
                  task={task}
                  onDelete={onDelete}
                  onStartEdit={onStartEdit}
                  isEditing={editingId === taskId}
                  editingText={editingText}
                  setEditingText={setEditingText}
                  onSaveEdit={onSaveEdit}
                  onCancelEdit={onCancelEdit}
                />
              );
            })
          )}
        </ul>
      </SortableContext>

      {/* Truco: para permitir soltar en columna vacía, hacemos el contenedor droppable
          via DnDKit usando over.id = columna (id). Esto ya funciona porque usamos id arriba,
          y DndKit detecta el "over" por colisión con ese elemento. */}
      <div style={{ height: 1 }} />
    </section>
  );
}

function TaskCard({
  id,
  task,
  onDelete,
  onStartEdit,
  isEditing,
  editingText,
  setEditingText,
  onSaveEdit,
  onCancelEdit,
}) {
  const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({
    id,
  });

  const style = {
    ...styles.card,
    transform: CSS.Transform.toString(transform),
    transition,
    opacity: isDragging ? 0.4 : 1,
  };

  return (
    <li ref={setNodeRef} style={style} {...attributes}>
      <div style={styles.cardTop}>
        {!isEditing ? (
          <p style={styles.cardTitle}>{task.title}</p>
        ) : (
          <input
            value={editingText}
            onChange={(e) => setEditingText(e.target.value)}
            style={{ ...styles.input, minWidth: 0, width: "100%" }}
            autoFocus
            onKeyDown={(e) => {
              if (e.key === "Enter") onSaveEdit();
              if (e.key === "Escape") onCancelEdit();
            }}
            placeholder="Editar título…"
          />
        )}

        <div style={styles.cardActions}>
          {!isEditing ? (
            <>
              <button onClick={() => onStartEdit(id)} style={styles.iconBtn}>
                Editar
              </button>
              <button
                onClick={() => onDelete(id)}
                style={styles.dangerBtn}
                title="Borrar tarea"
              >
                Borrar
              </button>
              <button
                type="button"
                style={styles.iconBtn}
                title="Arrastrar"
                {...listeners}
              >
                ⠿
              </button>
            </>
          ) : (
            <>
              <button onClick={onSaveEdit} style={styles.iconBtn}>
                Guardar
              </button>
              <button onClick={onCancelEdit} style={styles.secondary}>
                Cancelar
              </button>
            </>
          )}
        </div>
      </div>

      <div style={styles.cardMeta}>
        Creada: {new Date(task.createdAt).toLocaleString()}
      </div>
    </li>
  );
}