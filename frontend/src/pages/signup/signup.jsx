// This file creates the signup screen for the frontend.

import './signup.scss';
import { useState } from 'react';
import { Link } from 'react-router-dom';

export default function RenderSignUpPage() {
    // These variables store the credentials of the user
    const [name, setName] = useState('');
    const [surname, setSurname] = useState('');

    const [username, setUsername] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');

    const [date_of_birth, setDate_of_birth] = useState('');
    const [gender, setGender] = useState('');
    const [profile_picture, setProfile_picture] = useState('');

    const [created_at, setCreated_at] = useState('');
    const [last_active_at,] = useState('');

    const [company, setCompany] = useState('');
    const [role, setRole] = useState('');

    const [error, setError] = useState('');


    const handleSubmit = async (event) => {
        event.preventDefault();

        setError('');

        //later make specific element highlighted and then add an error at the bottom that comments about that missing info
        if (!name || !surname || !username || !email || !password || !date_of_birth || !gender || !profile_picture) {
            setError('Please enter ALL required credentials.');
            return;
        }

        const response = await fetch(
            'http://localhost:8000/signup.php',
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            }
        );



        const text = await response.text();

        console.log(text);
    };

    // container for the whole signup page
    // onsubmit better than onclick, also works with enter
    // need form for signup, sign up and contact bs
    return (
        <div className='signup-page'>
            <form className='signup-card' onSubmit={handleSubmit}>
                <Link to='/' className='return-button'>
                    <span className='arrow-icon'>←</span>
                    <span className='return-text'>Return</span>
                </Link>
                <h1>Sign Up</h1>
                <p>Enter your credentials.</p>

                <label htmlFor='name'>Name</label>
                <input
                    id='name'
                    name='name'
                    type='text'
                    value={name}
                    onChange={(credentials) => setName(credentials.target.value)}
                    placeholder='John'
                    autoComplete='name'
                    required
                />

                <label htmlFor='surname'>Surname</label>
                <input
                    id='surname'
                    name='surname'
                    type='text'
                    value={surname}
                    onChange={(credentials) => setSurname(credentials.target.value)}
                    placeholder='Smith'
                    autoComplete='surname'
                    required
                />

                <label htmlFor='username'>Username</label>
                <input
                    id='username'
                    name='username'
                    type='text'
                    value={username}
                    onChange={(credentials) => setUsername(credentials.target.value)}
                    placeholder='Smithy001'
                    autoComplete='username'
                    required
                />

                <label htmlFor='email'>Email</label>
                <input
                    id='email'
                    name='email'
                    type='email'
                    value={email}
                    onChange={(credentials) => setEmail(credentials.target.value)}
                    placeholder='you@example.com'
                    autoComplete='email'
                    required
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
                    required
                />

                <label htmlFor='date_of_birth'>Date of Birth</label>
                <input
                    id='date_of_birth'
                    name='date_of_birth'
                    type='date'
                    value={date_of_birth}
                    onChange={(credentials) => setDate_of_birth(credentials.target.value)}
                    placeholder='2000-01-01'
                    required
                />

                <label htmlFor='gender'>Gender</label>

                <form id='gender-form'>
                    <label htmlfor='Male'>Male</label>
                    <input type='radio' id='gender-male' name='gender' value='Male' />

                    <label htmlfor='Female'>Female</label>
                    <input type='radio' id='gender-female' name='gender' value='Female' />

                    <label htmlfor='Other'>Other</label>
                    <input
                        id='gender-other'
                        name='gender'
                        type='text'
                        value={gender}
                        onChange={(credentials) => setGender(credentials.target.value)}
                        placeholder='Please specify your gender.'
                    />
                </form>

                <label
                    id='created_at'
                    name='created_at'
                    type='datetime-local'
                    value={created_at}
                    onChange={(credentials) => setCreated_at(credentials.target.value)}
                    required
                />

                {error && (
                    <p className='signup-error'>
                        {error}
                    </p>
                )}
                <button type='submit'>Sign in</button>

                <p className='signup-link-row'>
                    <span>Need an account?</span>
                    <Link to='/register' className='signup-button'>Create account</Link>
                </p>
            </form>
        </div>
    );
}