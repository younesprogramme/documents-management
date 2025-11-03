import axios from 'axios';
import React, { useState } from 'react';

export default function UploadDocument() {
  const [file, setFile] = useState(null);
  const [title, setTitle] = useState("");

  const handleUpload = async (e) => {
    e.preventDefault();
    if (!file || !title) return alert("Veuillez remplir tous les champs");

    const formData = new FormData();
    formData.append("file", file);
    formData.append("title", title); // ✅ nouveau champ

    try {
      const token = localStorage.getItem('token');
      const res = await axios.post(
        "http://localhost:8000/api/documents",
        formData,
        {
          headers: {
            "Authorization": `Bearer ${token}`,
            "Content-Type": "multipart/form-data",
          },
        }
      );
      console.log("Upload réussi :", res.data);
    } catch (error) {
      console.error("Erreur d'upload :", error.response?.data || error.message);
    }
  };

  return (
    <form onSubmit={handleUpload}>
      <input
        type="text"
        placeholder="Titre du document"
        value={title}
        onChange={(e) => setTitle(e.target.value)}
      />
      <input
        type="file"
        onChange={(e) => setFile(e.target.files[0])}
      />
      <button type="submit">Uploader</button>
    </form>
  );
}
