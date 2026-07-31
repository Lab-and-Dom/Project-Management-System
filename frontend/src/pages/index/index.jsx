// this is the for the INDEX page

import { Link } from 'react-router-dom';

export default function TestRootInsertion() { // name isnt important, but you do need a function, you can use this one to test
    return (
        // this is a FRAGMENT "<> </>"(like div, span, section), its a parent element, and is required to surround any another html. 
        // Fragment is used when you dont want extra DOM (document object model) markup (DOM is used for document.getElementById and other objects)
        <>  <h1>LOADED SUCCESSFULLY</h1> 
            <div>
                Hello Lab! (joke cause its Hellow world ashahahahaa)
            </div>
        </>
    );
}

export function Index() {
    return (
        <>
            <header className='header'>

                <Link to='/' className='header-company-logo-container'>
                    <a className='header-company-logo'>Ladom</a>
                </Link>

                <div>
                    <Link to='/home' className='header-button'>Home</Link>
                    <Link to='#'     className='header-button'>#</Link>
                    <Link to='#'     className='header-button'>#</Link>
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
