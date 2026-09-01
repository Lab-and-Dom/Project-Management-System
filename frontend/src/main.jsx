// this is for ALL pages to function, not any 1 page specifically

import React from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Routes, Route } from 'react-router-dom';

// This is where you use the imports of functions to load other pages
// This file sets up the app's routing.
// Each Route maps a URL path to a page component.
import RenderIndex, { TestRootInsertion } from './pages/index/index.jsx'; // the TestRootInsertion is a default export and the Index is a regular export. The brackets help you verify what they are.
import RenderHome, { HomeTestRootInsertion } from './pages/home/home.jsx';
import RenderSignUpPage from './pages/signup/signup.jsx';
import RenderLoginPage from './pages/login/login.jsx';
import RenderAboutPage from './pages/about/about.jsx';
import RenderJsonPractice from './json-practice.jsx';

import "./main.scss"; // ONLY FOR GLOBAL CSS

// This is require for a page to RENDER, without adding the function through ROUTE, no page will ever show up
// The index-root always stays the same since its only running on 1 html file the WHOLE time, never changes
ReactDOM.createRoot(document.getElementById("index-root")).render(
    <BrowserRouter>
        <Routes>
            <Route path='/' element={<RenderIndex />} />
            <Route path='/home' element={<RenderHome />} />
            <Route path='/login' element={<RenderLoginPage />} />
            <Route path='/json' element={<RenderJsonPractice />} />
            <Route path='/signup' element={<RenderSignUpPage />} />
            <Route path='/about' element={<RenderAboutPage />} />
        </Routes>
    </BrowserRouter>
);

/*

The route path ALWAYS stays the same, no matter what, so all pages that want to
go back to index, have to be <Link to="/"></Link>

*/


/*
    // If i only want to insert 1 element, then i dont need a parent element like the ones i listed above (fragment, div, span, section), example:

    export function App() {
        return (
            <p>Hello</p> 
        );
    }

*/