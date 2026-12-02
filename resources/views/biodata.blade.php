
/* ===== NEW INTERACTIVE FEATURES ===== */

/* SCROLL PROGRESS */

.scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    width: 0%;
    height: 4px;
    background: linear-gradient(90deg, #777, #fff);
    z-index: 2000;
    box-shadow: 0 0 12px white;
}

/* DIGITAL CLOCK */

.digital-clock {
    display: inline-flex;
    gap: 10px;
    align-items: center;
    margin-top: 20px;
    padding: 12px 18px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: rgba(255,255,255,.07);
    font-size: 13px;
    color: white;
    letter-spacing: 2px;
}

/* FLOATING BUTTONS */

.floating-controls {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 1500;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.float-btn {
    width: 48px;
    height: 48px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 50%;
    background: rgba(15,15,15,.85);
    backdrop-filter: blur(10px);
    color: white;
    font-size: 19px;
    cursor: pointer;
    transition: .3s;
}

.float-btn:hover {
    background: white;
    color: black;
    transform: scale(1.12);
    box-shadow: 0 0 20px white;
}

/* CONTACT COPY BUTTON */

.copy-email {
    margin-top: 12px;
    padding: 12px 20px;
    background: transparent;
    color: white;
    border: 1px solid var(--border);
    border-radius: 7px;
    cursor: pointer;
    transition: .3s;
}

.copy-email:hover {
    background: white;
    color: black;
}

.copy-status {
    color: #ddd;
    font-size: 12px;
    margin-top: 12px;
    min-height: 18px;
}

/* CARD GLOW */

.info-card,
.education-card,
.skill,
.contact-box {
    position: relative;
    overflow: hidden;
}

.info-card:hover,
.education-card:hover,
.skill:hover {
    box-shadow: 0 0 25px rgba(255,255,255,.16);
}

/* MOBILE */

@media(max-width:768px) {
    .floating-controls {
        right: 15px;
        bottom: 15px;
    }

    .float-btn {
        width: 42px;
        height: 42px;
    }

    .digital-clock {
        font-size: 11px;
    }
}
