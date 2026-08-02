// this is the for the INDEX page

import { Link } from 'react-router-dom';
import { useState } from 'react';

import './index.scss'

export function TestRootInsertion() { // name isnt important, but you do need a function, you can use this one to test
    return (
        // this is a FRAGMENT "<> </>" (like div, span, section), its a parent element, and is required to surround any another html. 
        // Fragment is used when you dont want extra DOM (document object model) markup (DOM is used for document.getElementById and other objects)
        <h1>LOADED SUCCESSFULLY</h1> 
    );
}

export default function RenderIndex() {

    const [videoLoaded, setVideoLoaded] = useState(false);

    return (
        <>
            <header className='header'>
                <Link to='/' className='header-company-logo'>
                    Ladom
                </Link>

                <div>
                    <Link to='/home'  className='header-button'>
                        Home
                    </Link>

                    <Link to='/login' className='header-button'>
                        Login
                    </Link>

                    <Link to='/about' className='header-button'>
                        About
                    </Link>
                </div>

                <div className='floating-banner-container'>
                    <div className='floating-banner-border'></div>

                    <div className='floating-banner'>
                        <video className={`floating-banner-video ${videoLoaded ? 'loaded' : ''}`}
                            autoPlay
                            muted
                            loop
                            playsInline
                            onLoadedData={() => setVideoLoaded(true)}
                        >
                            <source 
                                src='/assets/videos/floating-banner-video-2.mp4'
                                type='video/mp4'
                            />
                            
                        </video>

                        <div className='floating-banner-content'>
                            <div className='header-container'>
                                <h1 className='floating-banner-header'>
                                    Working made: easy.
                                </h1>
                            </div>

                            <div className='button-container'>
                                <div className='banner-button-border'>
                                    <button className='floating-banner-button banner-button-one'>
                                        Click 1
                                    </button>
                                </div>

                                <div className='banner-button-border'>
                                    <button className='floating-banner-button banner-button-two'>
                                        Click 2
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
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
