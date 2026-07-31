// this is for ALL pages to function, not any 1 page specifically

import React from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Routes, Route } from 'react-router-dom';

// This is where you use the imports of functions to load other pages
// This file sets up the app's routing.
// Each Route maps a URL path to a page component.
import TestRootInsertion, { Index } from './pages/index/index.jsx'; // the TestRootInsertion is a default export and the Index is a regular export. The brackets help you verify what they are.
import HomeTestRootInsertion from './pages/home/home.jsx';
import LoginPage from './pages/login/login.jsx';

import "./pages/index/index.scss"; // ONLY FOR GLOBAL CSS

// The index-root always stays the same since its only running on 1 html file the WHOLE time, never changes
ReactDOM.createRoot(document.getElementById("index-root")).render(
    <BrowserRouter>
        <Routes>
            <Route path='/' element={<Index />} /> 
            <Route path='/home' element={<HomeTestRootInsertion />} />
            <Route path='/login' element={<LoginPage />} />
        </Routes>
    </BrowserRouter>
); 

/*

The route path ALWAYS stays the same, no matter what, so all pages that want to
go back to index, have to be <Link to="/"></Link>

*/
