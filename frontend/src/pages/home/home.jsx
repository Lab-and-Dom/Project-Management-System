import './home.scss';

import { Link } from 'react-router-dom';

export default function HomeTestRootInsertion() {
    return (
        <>  
            <h1>LOADED SUCCESSFULLY</h1>
            <div>
                <p>Hello Lab! (joke cause its Hellow world ashahahahaa)</p>
            </div>
            <Link to='/'>a</Link>
        </>
    );
}