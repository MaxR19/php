import { useEffect, useMemo, useRef, useState } from "react";
import { styles } from "./styles/kanbanStyles";

import {
  DndContext,
  PointerSensor,
  closestCenter,
  useSensor,
  useSensors,
} from "@dnd-kit/core";
import {
  SortableContext,
  useSortable,
  arrayMove,
  verticalListSortingStrategy,
} from "@dnd-kit/sortable";
import { CSS } from "@dnd-kit/utilities";

const STORAGE_KEY = "kanban_todo_pro_v1";

const COLUMNS = [
  { id: "todo", title: "Pendiente" },
  { id: "doing", title: "En progreso" },
  { id: "done", title: "Hecho" },
];

function makeTask(title) {
  return {
    id: crypto.randomUUID(),
    title: title.trim(),
    status: "todo",
    createdAt: Date.now(),
  };
}

function loadState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return { tasks: [] };
    const parsed = JSON.parse(raw);
    if (!parsed || !Array.isArray(parsed.tasks)) return { tasks: [] };
    return { tasks: parsed.tasks };
  } catch {
    return { tasks: [] };
  }
}

export default function App() {
  const [tasks, setTasks] = useState(() => loadState().tasks);
  const [newTitle, setNewTitle] = useState("");
  const [query, setQuery] = useState("");

  const addRef = useRef(null);
  const searchRef = useRef(null);

  // Persistencia
  useEffect(() => {
    localStorage.setItem(STORAGE_KEY, JSON.stringify({ tasks }));
  }, [tasks]);

  // Atajos globales: Ctrl/Cmd+K enfoca búsqueda, Esc limpia inputs
  useEffect(() => {
    function onKeyDown(e) {
      const isMac = navigator.platform.toLowerCase().includes("mac");
      const cmdK = (isMac ? e.metaKey : e.ctrlKey) && e.key.toLowerCase() === "k";
      if (cmdK) {
        e.preventDefault();
        searchRef.current?.focus();
      }
      if (e.key === "Escape") {
        // si estás en input, limpia ese input
        const el = document.activeElement;
        if (el === addRef.current) setNewTitle("");
        if (el === searchRef.current) setQuery("");
      }
    }
    window.addEventListener("keydown", onKeyDown);
    return () => window.removeEventListener("keydown", onKeyDown);
  }, []);

  const sensors = useSensors(useSensor(PointerSensor, { activationConstraint: { distance: 6 } }));

  const filteredTasks = useMemo(() => {
    const q = query.trim().toLowerCase();
    if (!q) return tasks;
    return tasks.filter((t) => t.title.toLowerCase().includes(q));
  }, [tasks, query]);

  const tasksByCol = useMemo(() => {
    const map = { todo: [], doing: [], done: [] };
    for (const t of filteredTasks) map[t.status].push(t);
    // orden: más recientes arriba
    for (const k of Object.keys(map)) {
      map[k].sort((a, b) => b.createdAt - a.createdAt);
    }
    return map;
  }, [filteredTasks]);

  function addTask(e) {
    e.preventDefault();
    const clean = newTitle.trim();
    if (!clean) return;
    setTasks((prev) => [makeTask(clean), ...prev]);
    setNewTitle("");
    addRef.current?.focus();
  }

  function clearAll() {
    setTasks([]);
  }

  function resetDemo() {
    const demo = [
      { id: crypto.randomUUID(), title: "Comprar leche", status: "todo", createdAt: Date.now() - 40000 },
      { id: crypto.randomUUID(), title: "Estudiar React DnD", status: "doing", createdAt: Date.now() - 30000 },
      { id: crypto.randomUUID(), title: "Enviar email", status: "done", createdAt: Date.now() - 20000 },
    ];
    setTasks(demo);
  }

  function findTask(id) {
    return tasks.find((t) => t.id === id);
  }

  // DnD: al soltar, si cambia de columna o de orden en la misma columna
  function onDragEnd(event) {
    const { active, over } = event;
    if (!over) return;

    const activeId = String(active.id);
    const overId = String(over.id);

    if (activeId === overId) return;

    const activeTask = findTask(activeId);
    if (!activeTask) return;

    // Si sueltas sobre una "columna"
    if (overId.startsWith("col:")) {
      const colId = overId.replace("col:", "");
      setTasks((prev) =>
        prev.map((t) => (t.id === activeId ? { ...t, status: colId } : t))
      );
      return;
    }

    // Si sueltas sobre otra tarjeta, reordenamos dentro de su columna destino
    const overTask = findTask(overId);
    if (!overTask) return;

    setTasks((prev) => {
      const next = [...prev];

      const fromIndex = next.findIndex((t) => t.id === activeId);
      const toIndex = next.findIndex((t) => t.id === overId);

      // si cambia de columna, primero cambiamos status
      if (next[fromIndex].status !== overTask.status) {
        next[fromIndex] = { ...next[fromIndex], status: overTask.status };
      }

      // arrayMove reordena el array global; es suficiente para este mini-proyecto
      return arrayMove(next, fromIndex, toIndex);
    });
  }

  return (
    <div style={styles.page}>
      <div style={styles.topbar}>
        <div>
          <h1 style={styles.title}>📌 Kanban To-do (pro)</h1>
          <p style={styles.hint}>
            Atajos: <b>Enter</b> añade · <b>Esc</b> limpia · <b>Ctrl/Cmd+K</b> busca
          </p>
        </div>

        <div style={styles.controls}>
          <form onSubmit={addTask} style={{ display: "flex", gap: 10, flexWrap: "wrap" }}>
            <input
              ref={addRef}
              value={newTitle}
              onChange={(e) => setNewTitle(e.target.value)}
              placeholder="Nueva tarea…"
              style={styles.input}
            />
            <button type="submit" style={styles.primary}>
              Añadir
            </button>
          </form>

          <input
            ref={searchRef}
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Buscar… (Ctrl/Cmd+K)"
            style={styles.input}
          />

          <button onClick={resetDemo} style={styles.secondary}>
            Demo
          </button>
          <button onClick={clearAll} style={styles.secondary}>
            Vaciar
          </button>
        </div>
      </div>

      <DndContext
        sensors={sensors}
        collisionDetection={closestCenter}
        onDragEnd={onDragEnd}
      >
        <div style={styles.board}>
          {COLUMNS.map((col) => (
            <Column
              key={col.id}
              id={col.id}
              title={col.title}
              tasks={tasksByCol[col.id]}
            />
          ))}
        </div>
      </DndContext>
    </div>
  );
}

function Column({ id, title, tasks }) {
  // Permitimos ordenar dentro de la columna
  return (
    <section style={styles.col}>
      <div style={styles.colHeader}>
        <h2 style={styles.colTitle}>{title}</h2>
        <span style={styles.badge}>{tasks.length}</span>
      </div>

      {/* Zona "soltable" al soltar sobre columna: usamos un id especial col:<id> */}
      <div id={`col:${id}`} style={{ display: "contents" }} />

      <SortableContext items={tasks.map((t) => t.id)} strategy={verticalListSortingStrategy}>
        <ul style={styles.list}>
          {tasks.length === 0 ? (
            <li style={styles.empty}>Suelta tareas aquí.</li>
          ) : (
            tasks.map((t) => <TaskCard key={t.id} task={t} />)
          )}
        </ul>
      </SortableContext>
    </section>
  );
}

function TaskCard({ task }) {
  const { attributes, listeners, setNodeRef, transform, transition, isDragging } =
    useSortable({ id: task.id });

  const style = {
    transform: CSS.Transform.toString(transform),
    transition,
    ...(isDragging ? styles.cardDragging : styles.card),
  };

  return (
    <li ref={setNodeRef} style={style} {...attributes} {...listeners}>
      <p style={styles.cardTitle}>{task.title}</p>
      <div style={styles.cardMeta}>
        {new Date(task.createdAt).toLocaleString()}
      </div>
    </li>
  );
}