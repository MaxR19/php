import { useState, useEffect } from "react";
import { login, logout } from "./api/auth";
import { listTasks, createTask, updateTask, deleteTask } from "./api/tasks";

function App() {
  const [token, setToken] = useState(localStorage.getItem("token"));
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  const [tasks, setTasks] = useState([]);
  const [title, setTitle] = useState("");

  // Para edición inline
  const [editingId, setEditingId] = useState(null);
  const [editingTitle, setEditingTitle] = useState("");

  const loadTasks = async () => {
    try {
      const res = await listTasks();
      setTasks(res.data.tasks);
    } catch (err) {
      console.log(err);
    }
  };

  const handleLogin = async () => {
    try {
      const res = await login({ email, password });
      localStorage.setItem("token", res.data.token);
      setToken(res.data.token);
      loadTasks();
    } catch (err) {
      alert("Login incorrecto");
    }
  };

  const handleLogout = async () => {
    try {
      // opcional: revocar token en backend
      await logout();
    } catch (err) {
      console.log("No se pudo cerrar sesión en el servidor");
    } finally {
      localStorage.removeItem("token");
      setToken(null);
      setTasks([]);
      setEditingId(null);
      setEditingTitle("");
    }
  };

  const handleCreate = async () => {
    if (!title.trim()) return;
    await createTask(title.trim());
    setTitle("");
    loadTasks();
  };

  // ✅ Toggle completed
  const handleToggleCompleted = async (task) => {
    const newCompleted = !task.completed;

    // Actualización optimista (se ve al instante)
    setTasks((prev) =>
      prev.map((t) => (t.id === task.id ? { ...t, completed: newCompleted } : t))
    );

    try {
      await updateTask(task.id, { completed: newCompleted });
    } catch (e) {
      // si falla, revertimos
      setTasks((prev) =>
        prev.map((t) =>
          t.id === task.id ? { ...t, completed: task.completed } : t
        )
      );
      alert("No se pudo actualizar");
    }
  };

  // ✏️ Empezar a editar
  const startEdit = (task) => {
    setEditingId(task.id);
    setEditingTitle(task.title);
  };

  // 💾 Guardar edición
  const saveEdit = async (taskId) => {
    const newTitle = editingTitle.trim();
    if (!newTitle) return;

    // optimista
    setTasks((prev) =>
      prev.map((t) => (t.id === taskId ? { ...t, title: newTitle } : t))
    );

    try {
      await updateTask(taskId, { title: newTitle });
      setEditingId(null);
      setEditingTitle("");
    } catch (e) {
      alert("No se pudo guardar el título");
      loadTasks(); // volvemos a sincronizar
    }
  };

  const handleDelete = async (taskId) => {
    await deleteTask(taskId);
    loadTasks();
  };

  useEffect(() => {
    if (token) loadTasks();
  }, [token]);

  return (
    <div style={{ padding: 40, maxWidth: 600 }}>
      <h1>Task App</h1>

      {!token && (
        <div>
          <h2>Login</h2>
          <input
            placeholder="Email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
          />
          <input
            placeholder="Password"
            type="password"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
          />
          <button onClick={handleLogin}>Login</button>
        </div>
      )}

      {token && (
        <div>
          <div style={{ display: "flex", gap: 12, alignItems: "center" }}>
            <h2 style={{ margin: 0 }}>Tareas</h2>
            <button onClick={handleLogout}>Logout</button>
          </div>

          <div style={{ display: "flex", gap: 8, marginTop: 12 }}>
            <input
              placeholder="Nueva tarea"
              value={title}
              onChange={(e) => setTitle(e.target.value)}
            />
            <button onClick={handleCreate}>Crear</button>
          </div>

          <ul style={{ marginTop: 16 }}>
            {tasks.map((task) => (
              <li key={task.id} style={{ marginBottom: 10 }}>
                {editingId === task.id ? (
                  <>
                    <input
                      value={editingTitle}
                      onChange={(e) => setEditingTitle(e.target.value)}
                    />
                    <button onClick={() => saveEdit(task.id)}>Guardar</button>
                    <button
                      onClick={() => {
                        setEditingId(null);
                        setEditingTitle("");
                      }}
                    >
                      Cancelar
                    </button>
                  </>
                ) : (
                  <>
                    <span
                      style={{
                        textDecoration: task.completed ? "line-through" : "none",
                        marginRight: 10,
                      }}
                    >
                      {task.title} {task.completed ? "✅" : "❌"}
                    </span>

                    <button onClick={() => handleToggleCompleted(task)}>
                      {task.completed ? "Marcar pendiente" : "Marcar hecha"}
                    </button>

                    <button onClick={() => startEdit(task)}>Editar</button>

                    <button onClick={() => handleDelete(task.id)}>Eliminar</button>
                  </>
                )}
              </li>
            ))}
          </ul>
        </div>
      )}
    </div>
  );
}

export default App;