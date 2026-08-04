import './about.scss';

import { Link } from 'react-router-dom';

export default function RenderAbout() {
    return (
        <>
            <header className='header'>

                <Link to='/' className='header-company-logo'>
                    Ladom
                </Link>

                <div>
                    <Link to='/home' className='header-button'>Home</Link>
                    <Link to='/login' className='header-button'>Login</Link>
                    <Link to='/about' className='header-button about-header-button'>About</Link>
                </div>

            </header>

            <footer className='footer'>
                <Link to='/' className='footer-company-logo'>
                    Ladom
                </Link>

                <p>Copyright 2027 Ladom</p>
            </footer>
        </>
    );
}