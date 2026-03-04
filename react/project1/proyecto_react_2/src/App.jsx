import SimpleForm from "./components/SimpleForm";

export default function App() {
  return (
    <main
      style={{
        minHeight: "100vh",
        display: "grid",
        placeItems: "center",
        padding: 16,
        background: "#f6f7fb",
      }}
    >
      <SimpleForm />
    </main>
  );
}