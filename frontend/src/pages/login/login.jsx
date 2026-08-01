// This file creates the login screen for the frontend.

import './login.scss';
import { useState } from 'react';
import { Link } from 'react-router-dom';

export default function RenderLoginPage() {
    // These variables store the email and password.
    // email contains, setemail changes, same for password and setpassword
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault(); // stops the page from refreshing
    };

    //another const later to connect to backend
    
    // container for the whole login page
    // onsubmit better than onclick, also works with enter
    // need form for login, sign up and contact bs
    return (
        <div className='login-page'>
            <form className='login-card' onSubmit={handleSubmit}>
                <h1>Login</h1>
                <p>Enter your bs.</p>

                <label htmlFor='email'>Email</label>
                <input
                    id='email'
                    type='email'
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder='you@example.com' //Shows example text while the input is empty.
                />

                <label htmlFor='password'>Password</label>
                <input
                    id='password'
                    type='password' //hides the password,doesnt encrypt it so still need backend for saftez
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder='••••••••'
                />

                <button type='submit'>Sign in</button>

                <p className='login-link-row'>
                    <span>Need an account?</span>
                    <Link to='/register'>Create account</Link>
                </p>
            </form>
        </div>
    );
}
