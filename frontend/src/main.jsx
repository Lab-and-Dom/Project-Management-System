// this is for ALL pages to function, not any 1 page specifically

import React from 'react';
import ReactDOM from 'react-dom/client';

import TestRootInsertion, { Index } from './pages/index/index.jsx'; // the TestRootInsertion is a default export and the Index is a regular export. The brackets help you verify what they are.
import "./pages/index/index.scss"; // ONLY FOR GLOBAL CSS

ReactDOM.createRoot(document.getElementById("index-root")).render(
    <Index />
);