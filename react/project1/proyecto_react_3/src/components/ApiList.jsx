import { useEffect, useMemo, useState } from "react";
import { styles } from "../styles/apiStyles";

const API_URL = "https://jsonplaceholder.typicode.com/posts";

export default function ApiList() {
  const [items, setItems] = useState([]);
  const [query, setQuery] = useState("");
  const [status, setStatus] = useState("idle"); // idle | loading | success | error
  const [error, setError] = useState(null);

  async function load() {
    try {
      setStatus("loading");
      setError(null);

      const res = await fetch(API_URL);
      if (!res.ok) {
        throw new Error(`HTTP ${res.status}`);
      }

      const data = await res.json();
      setItems(data);
      setStatus("success");
    } catch (e) {
      setStatus("error");
      setError(e instanceof Error ? e.message : "Error desconocido");
    }
  }

  useEffect(() => {
    load();
  }, []);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    if (!q) return items;
    return items.filter((p) => p.title.toLowerCase().includes(q));
  }, [items, query]);

  return (
    <section style={styles.card}>
      <header style={styles.header}>
        <h1 style={{ margin: 0 }}>🌐 API: Lista + buscador</h1>
        <p style={styles.sub}>
          Fuente: JSONPlaceholder (<code>/posts</code>)
        </p>
      </header>

      <div style={styles.controls}>
        <input
          value={query}
          onChange={(e) => setQuery(e.target.value)}
          placeholder="Buscar por título…"
          style={styles.input}
        />

        <button onClick={load} style={styles.secondary}>
          Recargar
        </button>
      </div>

      {status === "loading" && (
        <div style={styles.infoBox}>Cargando…</div>
      )}

      {status === "error" && (
        <div style={styles.errorBox}>
          <div style={{ fontWeight: 700 }}>Error al cargar</div>
          <div style={{ marginTop: 6, marginBottom: 10 }}>{error}</div>
          <button onClick={load} style={styles.primary}>
            Reintentar
          </button>
        </div>
      )}

      {status === "success" && (
        <>
          <div style={styles.meta}>
            Mostrando <b>{filtered.length}</b> de <b>{items.length}</b>
          </div>

          <ul style={styles.list}>
            {filtered.map((p) => (
              <li key={p.id} style={styles.item}>
                <div style={styles.itemTitle}>{p.title}</div>
                <div style={styles.itemBody}>{p.body}</div>
              </li>
            ))}
          </ul>

          {items.length > 0 && filtered.length === 0 && (
            <div style={styles.infoBox}>No hay resultados para tu búsqueda.</div>
          )}
        </>
      )}
    </section>
  );
}