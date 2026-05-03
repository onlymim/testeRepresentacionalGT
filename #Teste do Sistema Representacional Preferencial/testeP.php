     <article class="intro">
    <h2>Teste de Sistemas Representacionais</h2>
    
   
        
        <p>Para compreender o mundo, o ser humano utiliza os sentidos para coletar informações e experenciar diferentes situações do dia-a-dia. Quando nós pensamos, utilizamos os sentidos de maneira interna. Por isso, podemos pensar ao sentir algo (havendo sensações), ao falar (conversar consigo mesmo, havendo diálogo interno) e, também, ao visualizar imagens. Consequentemente, quando nós pensamos, re-apresentamos essas informações internamente.</p>
        <p>Para aprender a se comunicar em inglês de forma eficaz, por exemplo, é importante entender os diferentes sistemas representacionais que usamos para processar informações. A Programação Neurolinguística (PNL) identifica esses sentidos em 04 (quatro) Sistemas Representacionais Preferenciais: o auditivo, o visual, o cinestésico e o digital.</p>
    </article>
    
    <div class="warning">
        <strong>Instruções:</strong> Para cada uma das afirmativas abaixo, inclua a numeração em todos os quadrados de acordo com o sistema abaixo para indicar as suas preferências.<br>
        1 = A que menos te descreve<br>
        2 = A próxima (a que descreve você só um pouco)<br>
        3 = A próxima que melhor descreve você<br>
        4 = A que melhor te descreve<br>
        <strong>Não repita o mesmo número nos espaços de uma mesma pergunta!</strong>
    </div>
    
    <form id="testForm">
        <!-- Pergunta 1 -->
        <div class="question-container">
            <h3 class="question">1 - As decisões importantes que eu tomo são baseadas...</h3>
            <div class="option">
                <div class="option-text">em intuição.</div>
                <input class="option-input cinestesico" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">no que me soa melhor (naquilo que eu ouço).</div>
                <input class="option-input auditivo" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">no que parece melhor (naquilo que eu vejo).</div>
                <input class="option-input visual" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">em um estudo preciso e minucioso do assunto.</div>
                <input class="option-input digital" type="number" min="1" max="4">
            </div>
        </div>
        
        <!-- Pergunta 2 -->
        <div class="question-container">
            <h3 class="question">2 - Durante uma discussão eu sou mais influenciado(a)...</h3>
            <div class="option">
                <div class="option-text">pelo tom de voz de outra(s) pessoa(s).</div>
                <input class="option-input auditivo" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">se eu posso ou não ver o argumento do(s) outro(s).</div>
                <input class="option-input visual" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">pela lógica do argumento de outra(s) pessoa(s).</div>
                <input class="option-input digital" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">se eu me sintonizo ou não com os sentimentos reais do(s) outro(s).</div>
                <input class="option-input cinestesico" type="number" min="1" max="4">
            </div>
        </div>
        
        <!-- Pergunta 3 -->
        <div class="question-container">
            <h3 class="question">3 - Eu me comunico de maneira mais fácil sobre o que se passa comigo por meio...</h3>
            <div class="option">
                <div class="option-text">de como eu me visto e aparento.</div>
                <input class="option-input visual" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">dos sentimentos que eu compartilho.</div>
                <input class="option-input cinestesico" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">das palavras que eu escolho.</div>
                <input class="option-input digital" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">do tom da minha voz.</div>
                <input class="option-input auditivo" type="number" min="1" max="4">
            </div>
        </div>
        
        <!-- Pergunta 4 -->
        <div class="question-container">
            <h3 class="question">4 - Eu tenho muita facilidade para...</h3>
            <div class="option">
                <div class="option-text">encontrar o volume e a sintonia ideais em um sistema de som.</div>
                <input class="option-input auditivo" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">selecionar o ponto mais relevante relativo a um assunto interessante.</div>
                <input class="option-input digital" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">escolher os móveis mais confortáveis em um ambiente.</div>
                <input class="option-input cinestesico" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">escolher as combinações de cores mais ricas e atraentes.</div>
                <input class="option-input visual" type="number" min="1" max="4">
            </div>
        </div>
        
        <!-- Pergunta 5 -->
        <div class="question-container">
            <h3 class="question">5 - Eu me noto assim... (a frase abaixo que eu me identifico é...)</h3>
            <div class="option">
                <div class="option-text">estou em sintonia com os sons do ambiente.</div>
                <input class="option-input auditivo" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">tenho muita capacidade de raciocinar com dados e fatos novos.</div>
                <input class="option-input digital" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">sou bastante sensível à maneira como a roupa veste meu corpo.</div>
                <input class="option-input cinestesico" type="number" min="1" max="4">
            </div>
            <div class="option">
                <div class="option-text">respondo fortemente à aparência e às cores de uma sala.</div>
                <input class="option-input visual" type="number" min="1" max="4">
            </div>
        </div>
        
        <div class="btn-container">
            <button type="button" class="btn" onclick="vcad()">Calcular Resultados</button>
            <button type="reset" class="btn btn-reset">Limpar Respostas</button>
        </div>
    </form>
    </section>
    
    <div id="results"></div>
    
   <section class="contact-form">
    
    <section class="contact-form">
    <h3>Envie seus resultados</h3>
    <form id="contactForm" action="mail_sender.php" method="POST">
        <!-- Campos ocultos para os resultados -->
        <input type="hidden" name="_subject" value="Resultado do Teste de Sistemas Representacionais">
        <input type="hidden" name="Visual" id="resultVisual">
        <input type="hidden" name="Kinesthetic" id="resultCinestesico">
        <input type="hidden" name="Auditory" id="resultAuditivo">
        <input type="hidden" name="Digital" id="resultDigital">
        
        <!-- Campos visíveis com labels -->
        <label>
            Seu nome completo:
            <input type="text" name="nome" class="form-control" required>
        </label>
        
        <label>
            Telefone/Celular:
            <input type="tel" name="cel" class="form-control" required>
        </label>
        
        <label>
            Seu e-mail:
            <input type="email" name="email" class="form-control" required>
        </label>
        
        <!-- Botões -->
        <div class="btn-container">
            <button type="submit" class="btn">Enviar</button>
            <button type="reset" class="btn btn-reset">Limpar</button>
        </div>
    </form>
</section>