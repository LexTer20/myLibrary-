<nav class="main-navigation">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <span class="brand-icon">📚</span>
                <span class="brand-text">Library Management</span>
            </a>
        </div>
        
        <div class="nav-menu">
            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <span class="nav-icon">📚</span>
                <span class="nav-text">Books</span>
            </a>
            
            <a href="{{ route('borrowings.borrowers') }}" class="nav-link {{ request()->routeIs('borrowings.borrowers') ? 'active' : '' }}">
                <span class="nav-icon">👥</span>
                <span class="nav-text">Borrowers</span>
            </a>
            
            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <span class="nav-icon">🎓</span>
                <span class="nav-text">Students</span>
            </a>
            
            <a href="{{ route('borrowings.overdue') }}" class="nav-link {{ request()->routeIs('borrowings.overdue') ? 'active' : '' }} overdue-link">
                <span class="nav-icon">⚠️</span>
                <span class="nav-text">Overdue</span>
                @if(isset($stats) && $stats['overdue_books'] > 0)
                    <span class="nav-badge">{{ $stats['overdue_books'] }}</span>
                @endif
            </a>
        </div>
    </div>
</nav>

<style>
.main-navigation {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    margin-bottom: 30px;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 70px;
}

.nav-brand {
    display: flex;
    align-items: center;
}

.brand-link {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
    transition: opacity 0.3s ease;
}

.brand-link:hover {
    opacity: 0.9;
    text-decoration: none;
    color: white;
}

.brand-icon {
    font-size: 2rem;
    margin-right: 10px;
}

.brand-text {
    font-size: 1.3rem;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 0;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    text-decoration: none;
    color: white;
    font-weight: 500;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
    margin: 0 5px;
}

.nav-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
}

.nav-link.active {
    background-color: rgba(255, 255, 255, 0.2);
    color: white;
    font-weight: 600;
}

.nav-link.overdue-link {
    background-color: rgba(220, 53, 69, 0.2);
    border: 1px solid rgba(220, 53, 69, 0.3);
}

.nav-link.overdue-link:hover {
    background-color: rgba(220, 53, 69, 0.3);
}

.nav-icon {
    font-size: 1.2rem;
    margin-right: 8px;
}

.nav-text {
    font-size: 1rem;
}

.nav-badge {
    background-color: #dc3545;
    color: white;
    font-size: 0.75rem;
    font-weight: bold;
    padding: 2px 6px;
    border-radius: 10px;
    margin-left: 8px;
    min-width: 18px;
    text-align: center;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .nav-container {
        padding: 0 15px;
        height: 60px;
    }
    
    .brand-text {
        display: none;
    }
    
    .brand-icon {
        font-size: 1.8rem;
        margin-right: 0;
    }
    
    .nav-menu {
        gap: 0;
    }
    
    .nav-link {
        padding: 10px 12px;
        margin: 0 2px;
    }
    
    .nav-text {
        font-size: 0.9rem;
    }
    
    .nav-icon {
        font-size: 1.1rem;
        margin-right: 4px;
    }
}

@media (max-width: 480px) {
    .nav-link {
        padding: 8px 8px;
        margin: 0 1px;
    }
    
    .nav-text {
        display: none;
    }
    
    .nav-icon {
        margin-right: 0;
        font-size: 1.3rem;
    }
}
</style>
