// This file creates the login screen for the frontend.
// It uses React state to track what the user types into the form.

import './login.scss';
import { useState } from 'react';
import { Link } from 'react-router-dom';

export default function LoginPage() {
    // These  variables stores the email and password.
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');


}
