import React, { useEffect, useState } from "react";
import axios from "axios";

export default function DocumentList() {
  const [documents, setDocuments] = useState([]);

  useEffect(() => {
    const fetchDocuments = async () => {
      try {
        const token = localStorage.getItem("token"); // si tu as l’auth
        const res = await axios.get("http://localhost:8000/api/documents", {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        });
        setDocuments(res.data);
      } catch (error) {
        console.error("Erreur de chargement :", error.response?.data || error.message);
      }
    };

    fetchDocuments();
  }, []);

  return (
    <div className="container mt-3">
      <h2>📄 Liste des documents</h2>
      {documents.length === 0 ? (
        <p>Aucun document trouvé.</p>
      ) : (
        <ul className="list-group">
          {documents.map((doc) => (
            <li key={doc.id} className="list-group-item">
              <strong>{doc.title}</strong> — {doc.path}
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}
