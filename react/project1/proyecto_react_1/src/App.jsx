import { useMemo, useState } from "react";
import { styles } from "./styles/todoStyles";

export default function App() {
  const [tasks, setTasks] = useState([]); // { id, title, done }
  const [title, setTitle] = useState("");

  const remaining = useMemo(() => tasks.filter((t) => !t.done).length, [tasks]);

  function addTask(e) {
    e.preventDefault();
    const clean = title.trim();
    if (!clean) return;

    const newTask = {
      id: crypto.randomUUID(),
      title: clean,
      done: false,
    };

    setTasks((prev) => [newTask, ...prev]);
    setTitle("");
  }

  function toggleTask(id) {
    setTasks((prev) => prev.map((t) => (t.id === id ? { ...t, done: !t.done } : t)));
  }

  function deleteTask(id) {
    setTasks((prev) => prev.filter((t) => t.id !== id));
  }

  return (
    <main style={styles.page}>
      <section style={styles.card}>
        <header style={styles.header}>
          <h1 style={{ margin: 0 }}>📝 To-do básico</h1>
          <p style={styles.sub}>
            Pendientes: <b>{remaining}</b> / Total: <b>{tasks.length}</b>
          </p>
        </header>

        <form onSubmit={addTask} style={styles.row}>
          <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="Escribe una tarea y Enter…" style={styles.input}/>
          <button type="submit" style={styles.primary}>
            Añadir
          </button>
        </form>

        <ul style={styles.list}> {tasks.length === 0 ? 
          (
          <li style={styles.empty}>No hay tareas todavía.</li>
          ) : (
            tasks.map((t) => (
              <li key={t.id} style={styles.item}>
                <label style={styles.left}>
                  <input type="checkbox" checked={t.done} onChange={() => toggleTask(t.id)} />
                  <span
                    style={{
                      ...styles.text,
                      textDecoration: t.done ? "line-through" : "none",
                      opacity: t.done ? 0.6 : 1,
                    }}
                  >
                    {t.title}
                  </span>
                </label>
                <button onClick={() => deleteTask(t.id)} style={styles.danger}>
                  Borrar
                </button>
              </li>
            ))
          )}
        </ul>
      </section>
    </main>
  );
}