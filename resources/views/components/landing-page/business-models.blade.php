
<style>
.business-models-container {
    width: 100%;
    padding: 2rem 0;
    font-family: 'Inter', sans-serif;
}

.business-models-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 1.5rem;
    padding: 0 1rem;
}

.business-model-card {
    background: white;
    border-radius: 10px;
    padding: 1rem;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    position: relative;
    overflow: hidden;
}

.business-model-card:hover {
    transform: translateY(-5px);
}

.card-border-top {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: #ff6b35;
}

.card-icon {
    margin: 1.5rem 0;
    font-size: 2rem;
    color: #ff6b35;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.8rem;
    color: #333;
}

.card-description {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 1.2rem;
    line-height: 1.4;
}

.card-button {
    background: #ff6b35;
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 5px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease;
}

.card-button:hover {
    background: #e85a24;
}

@media (max-width: 1200px) {
    .business-models-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .business-models-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .business-models-grid {
        grid-template-columns: 1fr;
    }
}
</style> 