<article class="intro">
    <h2>Representational Systems Test</h2>
    
    <p>To understand the world, human beings use their senses to collect information and experience different day-to-day situations. When we think, we use our senses internally. Therefore, we can think by feeling something (sensations), by speaking (talking to ourselves, having an internal dialogue), and also by visualizing images. Consequently, when we think, we re-present this information internally.</p>
    
    <p>To learn how to communicate in English effectively, for example, it is important to understand the different representational systems we use to process information. Neuro-Linguistic Programming (NLP) identifies these senses into 04 (four) Preferred Representational Systems: Auditory, Visual, Kinesthetic, and Digital.</p>
</article>

<div class="warning">
    <strong>Instructions:</strong> For each of the statements below, assign a number to all the boxes according to the system below to indicate your preferences.<br>
    1 = Least describes you<br>
    2 = Next (describes you only a little)<br>
    3 = Next best describes you<br>
    4 = Best describes you<br>
    <strong>Do not repeat the same number in the spaces of the same question!</strong>
</div>

<form id="testForm">
    <div class="question-container">
        <h3 class="question">1 - The important decisions I make are based on...</h3>
        <div class="option">
            <div class="option-text">intuition.</div>
            <input class="option-input cinestesico" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">what sounds best to me (what I hear).</div>
            <input class="option-input auditivo" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">what looks best (what I see).</div>
            <input class="option-input visual" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">a precise and thorough study of the subject.</div>
            <input class="option-input digital" type="number" min="1" max="4">
        </div>
    </div>
    
    <div class="question-container">
        <h3 class="question">2 - During a discussion, I am most influenced by...</h3>
        <div class="option">
            <div class="option-text">the other person's tone of voice.</div>
            <input class="option-input auditivo" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">whether or not I can "see" the other's argument.</div>
            <input class="option-input visual" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">the logic of the other person's argument.</div>
            <input class="option-input digital" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">whether or not I am in tune with the other person's real feelings.</div>
            <input class="option-input cinestesico" type="number" min="1" max="4">
        </div>
    </div>
    
    <div class="question-container">
        <h3 class="question">3 - I communicate most easily about what is happening with me through...</h3>
        <div class="option">
            <div class="option-text">how I dress and look.</div>
            <input class="option-input visual" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">the feelings I share.</div>
            <input class="option-input cinestesico" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">the words I choose.</div>
            <input class="option-input digital" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">the tone of my voice.</div>
            <input class="option-input auditivo" type="number" min="1" max="4">
        </div>
    </div>
    
    <div class="question-container">
        <h3 class="question">4 - It is very easy for me to...</h3>
        <div class="option">
            <div class="option-text">find the ideal volume and tuning on a sound system.</div>
            <input class="option-input auditivo" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">select the most relevant point regarding an interesting subject.</div>
            <input class="option-input digital" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">choose the most comfortable furniture in a room.</div>
            <input class="option-input cinestesico" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">choose the richest and most attractive color combinations.</div>
            <input class="option-input visual" type="number" min="1" max="4">
        </div>
    </div>
    
    <div class="question-container">
        <h3 class="question">5 - I notice myself like this... (I identify with this statement...)</h3>
        <div class="option">
            <div class="option-text">I am in tune with the sounds of the environment.</div>
            <input class="option-input auditivo" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">I have a great ability to reason with new facts and data.</div>
            <input class="option-input digital" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">I am very sensitive to the way clothes fit my body.</div>
            <input class="option-input cinestesico" type="number" min="1" max="4">
        </div>
        <div class="option">
            <div class="option-text">I respond strongly to the appearance and colors of a room.</div>
            <input class="option-input visual" type="number" min="1" max="4">
        </div>
    </div>
    
    <div class="btn-container">
        <button type="button" class="btn" onclick="vcadEnglish()">Calculate Results</button>
        <button type="reset" class="btn btn-reset">Clear Answers</button>
    </div>
</form>

<div id="results"></div>

<section class="contact-form">
    <h3>Send your results</h3>
    <form id="contactForm" <form id="contactForm" action="mail_sender.php" method="POST">>
        <input type="hidden" name="_subject" value="Representational Systems Test Results">
        <input type="hidden" name="Visual" id="resultVisual">
        <input type="hidden" name="Kinesthetic" id="resultCinestesico">
        <input type="hidden" name="Auditory" id="resultAuditivo">
        <input type="hidden" name="Digital" id="resultDigital">
        
        <label>
            Your full name:
            <input type="text" name="nome" class="form-control" required>
        </label>
        
        <label>
            Phone/Mobile:
            <input type="tel" name="cel" class="form-control" required>
        </label>
        
        <label>
            Your e-mail:
            <input type="email" name="email" class="form-control" required>
        </label>
        
        <div class="btn-container">
            <button type="submit" class="btn">Send</button>
            <button type="reset" class="btn btn-reset">Clear</button>
        </div>
    </form>
</section>