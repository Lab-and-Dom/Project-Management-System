// this is the for the INDEX page

import { Link } from 'react-router-dom';

import './index.scss'

export function TestRootInsertion() { // name isnt important, but you do need a function, you can use this one to test
    return (
        // this is a FRAGMENT "<> </>" (like div, span, section), its a parent element, and is required to surround any another html. 
        // Fragment is used when you dont want extra DOM (document object model) markup (DOM is used for document.getElementById and other objects)
        <h1>LOADED SUCCESSFULLY</h1> 
    );
}

export default function RenderIndex() {
    return (
        <>
            <header className='header'>
                <Link to='/' className='header-company-logo'>
                    Ladom
                </Link>

                <div>
                    <Link to='/home'  className='header-button'>Home</Link>
                    <Link to='/login' className='header-button'>Login</Link>
                    <Link to='/about' className='header-button'>About</Link>
                </div>

                <div className='floating-banner-container'>
                    <div className='floating-banner'></div>
                </div>
            </header>
        </>
    )
}



/*
    // If i only want to insert 1 element, then i dont need a parent element like the ones i listed above (fragment, div, span, section), example:

    export function App() {
        return (
            <p>Hello</p> 
        );
    }

*/
