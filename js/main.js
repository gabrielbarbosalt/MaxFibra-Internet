// JavaScript Interativo - MaxFibra Manaus

document.addEventListener('DOMContentLoaded', () => {
    // FAQ Accordion
    const faqCards = document.querySelectorAll('.faq-card');
    
    faqCards.forEach(card => {
        const question = card.querySelector('.faq-question');
        question.addEventListener('click', () => {
            // Fecha outros FAQs abertos
            faqCards.forEach(otherCard => {
                if (otherCard !== card && otherCard.classList.contains('active')) {
                    otherCard.classList.remove('active');
                }
            });
            
            // Alterna o estado do FAQ atual
            card.classList.toggle('active');
        });
    });
});
