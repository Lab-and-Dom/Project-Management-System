// this is for all pages, not any 1 page specifically

import React from 'react';
import ReactDOM from 'react-dom/client';

import App from './pages/index/index.jsx'
import "./pages/index/index.scss"; // ONLY FOR GLOBAL CSS

ReactDOM.createRoot(document.getElementById("root")).render(
    <App />
);