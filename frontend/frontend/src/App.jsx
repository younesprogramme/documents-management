import React from 'react';
import UploadDocument from './components/UploadDocument.jsx';
import DocumentList from './components/DocumentList.jsx';

function App(){
    return (
        <div>
            <h1>Gestion de Documents</h1>
            <UploadDocument/>
            <DocumentList/>
        </div>
    );
}
export default App;