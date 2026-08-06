// This file creates the login screen for the frontend.

import './login.scss';
import { useState } from 'react';
import { Link } from 'react-router-dom';

export default function RenderLoginPage() {
    // These variables store the email and password.
    // email contains, setemail changes, same for password and setpassword
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');

    const handleSubmit = (event) => {
        event.preventDefault();

        setError('');
        if (!email || !password) {
            setError('Please enter both email and password.');
            return;
        }
        // only here for testing, will replace when backend exists
        console.log('Email:', email);
        console.log('Password:', password);
    };

    // another const later to connect to backend

    // container for the whole login page
    // onsubmit better than onclick, also works with enter
    // need form for login, sign up and contact bs
    return (
        <div className='login-page'>
            <form className='login-card' onSubmit={handleSubmit}>
                <Link to='/' className='return-button'>
                    <span className='arrow-icon'>←</span>
                    <span className='return-text'>Return</span>
                </Link>
                <h1>Login</h1>
                <p>Enter your credentials.</p>

                <label htmlFor='email'>Email</label>
                <input
                    id='email'
                    name='email'
                    type='email'
                    value={email}
                    onChange={(credentials) => setEmail(credentials.target.value)}
                    placeholder='you@example.com'
                    autoComplete='email'

                />

                <label htmlFor='password'>Password</label>
                <input
                    id='password'
                    name='password'
                    type='password'
                    value={password}
                    onChange={(credentials) => setPassword(credentials.target.value)}
                    placeholder='••••••••'
                    autoComplete='current-password'

                />
                {error && (
                    <p className='login-error'>
                        {error}
                    </p>
                )}
                <button type='submit'>Sign in</button>

                <p className='login-link-row'>
                    <span>Need an account?</span>
                    <Link to='/register' className='signup-button'>Create account</Link>
                </p>
            </form>
        </div>
    );
}