import ApiList from "./components/ApiList";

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
      <ApiList />
    </main>
  );
}