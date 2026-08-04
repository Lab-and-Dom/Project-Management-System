import './home.scss';

import { Link } from 'react-router-dom';

export function HomeTestRootInsertion() {
    return (
        <>
            <header className='header'>

                <Link to='/' className='header-company-logo-container'>
                    <a className='header-company-logo'>Ladom</a>
                </Link>

                <div>
                    <Link to='/home' className='header-button home-header-button'>Home</Link>
                    <Link to='/login' className='header-button'>Login</Link>
                    <Link to='/about' className='header-button'>About</Link>
                </div>

            </header>
        </>
    );
}

export default function RenderHome() {
    return (
        <>
            <div className='page-wrapper'>
                <header className='header'>

                    <Link to='/' className='header-company-logo'>
                        Ladom
                    </Link>

                    <div>
                        <Link to='/home' className='header-button home-header-button'>Home</Link>
                        <Link to='/login' className='header-button'>Login</Link>
                        <Link to='/about' className='header-button'>About</Link>
                    </div>

                </header>

                <footer className='footer'>
                    <Link to='/' className='footer-company-logo'>
                        Ladom
                    </Link>

                    <p>Copyright 2027 Ladom</p>
                </footer>
            </div>
        </>
    );
}