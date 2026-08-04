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
            <div className='page-wrapper'>
                <header className='header'>
                    <Link to='/' className='header-company-logo'>
                        Ladom
                    </Link>

                    <div>
                        <Link to='/home' className='header-button'>
                            Home
                        </Link>

                        <Link to='/login' className='header-button'>
                            Login
                        </Link>

                        <Link to='/about' className='header-button'>
                            About
                        </Link>
                    </div>
                </header>

                <div className={`floating-banner-container ${videoLoaded ? 'show' : ''}`}>
                    <div className='floating-banner-border'></div>

                    <div className='floating-banner'>
                        <video className={`floating-banner-video ${videoLoaded ? 'loaded' : ''}`}
                            preload="auto"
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
                                        Pricing
                                    </button>
                                </div>

                                <div className='banner-button-border'>
                                    <button className='floating-banner-button banner-button-two'>
                                        About
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div className='showcase-container OBVIOUSLY-NOT-DONE'>
                    <div className='showcase-item showcase-item-1'>
                        <p>1</p>
                    </div>

                    <div className='showcase-item showcase-item-2'>
                        <p>2</p>
                    </div>

                    <div className='showcase-item showcase-item-3'>
                        <p>3</p>
                    </div>

                    <div className='showcase-item showcase-item-4'>
                        <p>4</p>
                    </div>

                    <div className='showcase-item showcase-item-5'>
                        <p>5</p>
                    </div>
                </div>

                <div className='pricing-container OBVIOUSLY-NOT-DONE'>
                    <div className='pricing-option pricing-option-1'>
                        <h2 className='pricing-option-title'>Pricing option 1</h2>
                        <p className='pricing-option-price'>Free</p>
                        <div className='pricing-option-body'>
                            <div className='pricing-pros'>
                                <h3 className='pricing-pros-title'>Pros:</h3>
                                <ol className='pricing-pros-list'>
                                    <li className='pricing-pros-item'>1</li>
                                    <li className='pricing-pros-item'>2</li>
                                    <li className='pricing-pros-item'>3</li>
                                    <li className='pricing-pros-item'>4</li>
                                    <li className='pricing-pros-item'>5</li>
                                </ol>
                            </div>

                            <div className='pricing-cons'>
                                <h3 className='pricing-cons-title'>Cons:</h3>
                                <ol className='pricing-cons-list'>
                                    <li className='pricing-cons-item'>1</li>
                                    <li className='pricing-cons-item'>2</li>
                                    <li className='pricing-cons-item'>3</li>
                                    <li className='pricing-cons-item'>4</li>
                                    <li className='pricing-cons-item'>5</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div className='pricing-option pricing-option-2'>
                        <h2 className='pricing-option-title'>Pricing option 2</h2>
                        <p className='pricing-option-price'>Free</p>
                        <div className='pricing-option-body'>
                            <div className='pricing-pros'>
                                <h3 className='pricing-pros-title'>Pros:</h3>
                                <ol className='pricing-pros-list'>
                                    <li className='pricing-pros-item'>1</li>
                                    <li className='pricing-pros-item'>2</li>
                                    <li className='pricing-pros-item'>3</li>
                                    <li className='pricing-pros-item'>4</li>
                                    <li className='pricing-pros-item'>5</li>
                                </ol>
                            </div>

                            <div className='pricing-cons'>
                                <h3 className='pricing-cons-title'>Cons:</h3>
                                <ol className='pricing-cons-list'>
                                    <li className='pricing-cons-item'>1</li>
                                    <li className='pricing-cons-item'>2</li>
                                    <li className='pricing-cons-item'>3</li>
                                    <li className='pricing-cons-item'>4</li>
                                    <li className='pricing-cons-item'>5</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div className='pricing-option pricing-option-3'>
                        <h2 className='pricing-option-title'>Pricing option 3</h2>
                        <p className='pricing-option-price'>Free</p>
                        <div className='pricing-option-body'>
                            <div className='pricing-pros'>
                                <h3 className='pricing-pros-title'>Pros:</h3>
                                <ol className='pricing-pros-list'>
                                    <li className='pricing-pros-item'>1</li>
                                    <li className='pricing-pros-item'>2</li>
                                    <li className='pricing-pros-item'>3</li>
                                    <li className='pricing-pros-item'>4</li>
                                    <li className='pricing-pros-item'>5</li>
                                </ol>
                            </div>

                            <div className='pricing-cons'>
                                <h3 className='pricing-cons-title'>Cons:</h3>
                                <ol className='pricing-cons-list'>
                                    <li className='pricing-cons-item'>1</li>
                                    <li className='pricing-cons-item'>2</li>
                                    <li className='pricing-cons-item'>3</li>
                                    <li className='pricing-cons-item'>4</li>
                                    <li className='pricing-cons-item'>5</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <footer className='footer'>
                    <Link to='/' className='footer-company-logo'>
                        Ladom
                    </Link>

                    <p>Copyright 2027 Ladom</p>
                </footer>
            </div>
        </>
    )
}