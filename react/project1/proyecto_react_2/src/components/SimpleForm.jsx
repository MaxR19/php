import { useMemo, useState } from "react";
import { styles } from "../styles/formStyles";

const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i;

export default function SimpleForm() {
  const [values, setValues] = useState({ name: "", email: "" });
  const [touched, setTouched] = useState({ name: false, email: false });
  const [submitted, setSubmitted] = useState(false);

  function setField(field, value) {
    setValues((prev) => ({ ...prev, [field]: value }));
    setSubmitted(false);
  }

  function onBlur(field) {
    setTouched((prev) => ({ ...prev, [field]: true }));
  }

  const errors = useMemo(() => {
    const e = {};

    const name = values.name.trim();
    if (name.length < 2) e.name = "El nombre debe tener al menos 2 caracteres.";

    const email = values.email.trim();
    if (!emailRegex.test(email)) e.email = "Introduce un email válido.";

    return e;
  }, [values]);

  const canSubmit = Object.keys(errors).length === 0;

  function submit(e) {
    e.preventDefault();

    // forzamos mostrar errores si intentan enviar “a ciegas”
    setTouched({ name: true, email: true });

    if (!canSubmit) return;

    // Aquí normalmente llamarías a una API
    console.log("Formulario enviado:", values);

    setSubmitted(true);
    setValues({ name: "", email: "" });
    setTouched({ name: false, email: false });
  }

  const showNameError = touched.name && errors.name;
  const showEmailError = touched.email && errors.email;

  return (
    <section style={styles.card}>
      <header style={styles.header}>
        <h1 style={{ margin: 0 }}>📨 Formulario simple</h1>
        <p style={styles.sub}>Validación en tiempo real + submit controlado.</p>
      </header>

      <form onSubmit={submit} style={styles.form}>
        <div style={styles.field}>
          <label style={styles.label} htmlFor="name">
            Nombre
          </label>
          <input
            id="name"
            value={values.name}
            onChange={(e) => setField("name", e.target.value)}
            onBlur={() => onBlur("name")}
            placeholder="Ej: Ana"
            style={{
              ...styles.input,
              borderColor: showNameError ? "#d33" : "#ddd",
            }}
            autoComplete="name"
          />
          {showNameError ? (
            <div style={styles.error}>{errors.name}</div>
          ) : (
            <div style={styles.helper}>Mínimo 2 caracteres.</div>
          )}
        </div>

        <div style={styles.field}>
          <label style={styles.label} htmlFor="email">
            Email
          </label>
          <input
            id="email"
            value={values.email}
            onChange={(e) => setField("email", e.target.value)}
            onBlur={() => onBlur("email")}
            placeholder="ejemplo@correo.com"
            style={{
              ...styles.input,
              borderColor: showEmailError ? "#d33" : "#ddd",
            }}
            autoComplete="email"
          />
          {showEmailError ? (
            <div style={styles.error}>{errors.email}</div>
          ) : (
            <div style={styles.helper}>Debe tener formato válido.</div>
          )}
        </div>

        <button
          type="submit"
          disabled={!canSubmit}
          style={{
            ...styles.primary,
            opacity: canSubmit ? 1 : 0.6,
            cursor: canSubmit ? "pointer" : "not-allowed",
          }}
        >
          Enviar
        </button>

        {submitted && (
          <div style={styles.success}>✅ Enviado correctamente.</div>
        )}
      </form>
    </section>
  );
}