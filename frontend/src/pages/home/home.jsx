import './home.scss';

import { Link } from 'react-router-dom';

export default function HomeTestRootInsertion() {
    return (
        <>  
            <header className='header'>

                <Link to='/' className='header-company-logo-container'>
                    <a className='header-company-logo'>Ladom</a>
                </Link>

                <div>
                    <Link to='/home' className='header-button home-header-button'>Home</Link>
                    <Link to='#'     className='header-button'>#</Link>
                    <Link to='#'     className='header-button'>#</Link>
                </div>

            </header>
        </>
    );
}