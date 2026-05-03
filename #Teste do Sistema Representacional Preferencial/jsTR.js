function mudaIdioma(url){
	
	let conteudo = document.getElementById('conteudoT');
	
	let imgLoading = document.getElementById('imgL');
	
	if(!imgLoading){
	        imgLoading = document.createElement('img');
			imgLoading.id = 'imgL';
			imgLoading.src = '';
			imgLoading.style.width = '50px';
	
	        conteudo.appendChild(imgLoading);
	}
	
	let teste = new XMLHttpRequest();	
	
	teste.open('GET', url);
	
	teste.onreadystatechange = () => {
		if(teste.readyState == 4 && teste.status == 200){	
			
			document.getElementById('imgL').remove();
			conteudo.innerHTML = teste.responseText;
		}		
	}
		
	teste.send();	
}

function vcad() {
    let visualSum = 0, cinestesicoSum = 0, auditivoSum = 0, digitalSum = 0;

    try {
        // MUDANÇA AQUI: Buscamos apenas os inputs que estão dentro do 'conteudoT'
        const container = document.getElementById('conteudoT');
        const visualInputs = Array.from(container.querySelectorAll('.visual'));
        const cinestesicoInputs = Array.from(container.querySelectorAll('.cinestesico'));
        const auditivoInputs = Array.from(container.querySelectorAll('.auditivo'));
        const digitalInputs = Array.from(container.querySelectorAll('.digital'));

        // --- Suas Verificações de Erro (Mantidas) ---
        const verificaMaiorQue4 = (inputs) => {
            for (const input of inputs) {
                if (parseInt(input.value) > 4) throw new Error("Não digite números maiores que 4!");
            }
        };
        const verificaMenorQue1 = (inputs) => {
            for (const input of inputs) {
                if (parseInt(input.value) < 1 || isNaN(parseInt(input.value))) throw new Error("Preencha todos os campos com números de 1 a 4!");
            }
        };
        const verificaDuplicatasPorPergunta = (visual, cinestesico, auditivo, digital) => {
            const valores = [visual.value, cinestesico.value, auditivo.value, digital.value];
            return new Set(valores).size !== valores.length;
        };

        verificaMaiorQue4(visualInputs); verificaMaiorQue4(cinestesicoInputs);
        verificaMaiorQue4(auditivoInputs); verificaMaiorQue4(digitalInputs);
        verificaMenorQue1(visualInputs); verificaMenorQue1(cinestesicoInputs);
        verificaMenorQue1(auditivoInputs); verificaMenorQue1(digitalInputs);

        for (let i = 0; i < visualInputs.length; i++) {
            if (verificaDuplicatasPorPergunta(visualInputs[i], cinestesicoInputs[i], auditivoInputs[i], digitalInputs[i])) {
                throw new Error(`Erro: valores repetidos na pergunta ${i + 1}!`);
            }
        }

        // --- Cálculos ---
        const sumInputs = (inputs) => inputs.reduce((total, input) => total + (parseInt(input.value) || 0), 0);
        visualSum = sumInputs(visualInputs);
        cinestesicoSum = sumInputs(cinestesicoInputs);
        auditivoSum = sumInputs(auditivoInputs);
        digitalSum = sumInputs(digitalInputs);

        // Preenche os campos ocultos
        document.getElementById('resultVisual').value = visualSum;
        document.getElementById('resultCinestesico').value = cinestesicoSum;
        document.getElementById('resultAuditivo').value = auditivoSum;
        document.getElementById('resultDigital').value = digitalSum;

        // Exibir Resultados em PORTUGUÊS
        document.getElementById('results').innerHTML = `
            <div class="question-container">
                <h3>Seus Resultados:</h3>
                <div class="result-item">Visual: ${visualSum}</div>
                <div class="result-item">Cinestésico: ${cinestesicoSum}</div>
                <div class="result-item">Auditivo: ${auditivoSum}</div>
                <div class="result-item">Digital: ${digitalSum}</div>
				
                        <h4 style="margin-top: 20px;">Interpretação dos Resultados:</h4>
                        <p><strong>Visual:</strong> Você tem facilidade para 'sonhar acordado' e imaginar, pois utiliza imagens internamente, visualiza e cria imagens mentais para melhor compreensão. Com essa preferência, pode desenvolver interesses por artes visuais, TV, moda, fotografia, desenho, filmes, decoração de ambientes etc.</p>
                        <p><strong>Dicas para acelerar o aprendizado:</strong> Assista a filmes, séries e vídeos. Tente imaginar cenas e situações enquanto aprende vocabulário.</p>
                        
                        <p><strong>Cinestésico:</strong> Envolve sensações físicas como toque, equilíbrio e outras experiências sensoriais. Você possui característica sensível e tende a demonstrar interesses por interações sociais, dança, esportes, ginástica etc.</p>
                        <p><strong>Dicas para acelerar o aprendizado:</strong> Participe de atividades práticas como esportes, dança e interações sociais. Isso ajudará a associar palavras e expressões a experiências físicas.</p>
                        
                        <p><strong>Auditivo:</strong> Você processa informações principalmente através de sons e diálogos. Tem facilidade com músicas, ritmos e conversas.</p>
                        <p><strong>Dicas para acelerar o aprendizado:</strong> Ouça podcasts, músicas e diálogos em inglês. Repita em voz alta o que ouve.</p>
                        
                        <p><strong>Digital (Auditivo Digital):</strong> Envolve o uso de palavras e diálogo interno para pensar. Você tende a ser mais lógico e racional, com interesses por atividades que exigem processamento e reflexão.</p>
                        <p><strong>Dicas para acelerar o aprendizado:</strong> Pratique a leitura, escreva diários ou faça anotações. Reflita sobre conceitos e ideias para desenvolver sua habilidade de raciocínio lógico.</p>
                        
                        <p>Lembre-se que todos nós temos preferências diferentes, mas explorar esses sistemas representacionais pode enriquecer sua jornada de aprendizado!</p>
                    </div>
                `;

            } catch (error) {
                alert(error.message);
                console.error("Erro:", error);
            }
        }

        function vcadEnglish() {
    let visualSum = 0, cinestesicoSum = 0, auditivoSum = 0, digitalSum = 0;

    try {
        // MUDANÇA AQUI: Buscamos apenas os inputs que estão dentro do 'conteudoT'
        const container = document.getElementById('conteudoT');
        const visualInputs = Array.from(container.querySelectorAll('.visual'));
        const cinestesicoInputs = Array.from(container.querySelectorAll('.cinestesico'));
        const auditivoInputs = Array.from(container.querySelectorAll('.auditivo'));
        const digitalInputs = Array.from(container.querySelectorAll('.digital'));

        // --- Verificações de Erro em INGLÊS ---
        const verificaMaiorQue4 = (inputs) => {
            for (const input of inputs) {
                if (parseInt(input.value) > 4) throw new Error("Do not enter numbers greater than 4!");
            }
        };
        const verificaMenorQue1 = (inputs) => {
            for (const input of inputs) {
                if (parseInt(input.value) < 1 || isNaN(parseInt(input.value))) throw new Error("Please fill all fields with numbers between 1 and 4!");
            }
        };
        const verificaDuplicatasPorPergunta = (visual, cinestesico, auditivo, digital) => {
            const valores = [visual.value, cinestesico.value, auditivo.value, digital.value];
            return new Set(valores).size !== valores.length;
        };

        verificaMaiorQue4(visualInputs); verificaMaiorQue4(cinestesicoInputs);
        verificaMaiorQue4(auditivoInputs); verificaMaiorQue4(digitalInputs);
        verificaMenorQue1(visualInputs); verificaMenorQue1(cinestesicoInputs);
        verificaMenorQue1(auditivoInputs); verificaMenorQue1(digitalInputs);

        for (let i = 0; i < visualInputs.length; i++) {
            if (verificaDuplicatasPorPergunta(visualInputs[i], cinestesicoInputs[i], auditivoInputs[i], digitalInputs[i])) {
                throw new Error(`Error: repeated values in question ${i + 1}!`);
            }
        }

        const sumInputs = (inputs) => inputs.reduce((total, input) => total + (parseInt(input.value) || 0), 0);
        visualSum = sumInputs(visualInputs);
        cinestesicoSum = sumInputs(cinestesicoInputs);
        auditivoSum = sumInputs(auditivoInputs);
        digitalSum = sumInputs(digitalInputs);

        document.getElementById('resultVisual').value = visualSum;
        document.getElementById('resultCinestesico').value = cinestesicoSum;
        document.getElementById('resultAuditivo').value = auditivoSum;
        document.getElementById('resultDigital').value = digitalSum;

        // Exibir Resultados em INGLÊS
        document.getElementById('results').innerHTML = `
            <div class="question-container">
                <h3>Your Results:</h3>
                <div class="result-item">Visual: ${visualSum}</div>
                <div class="result-item">Kinesthetic: ${cinestesicoSum}</div>
                <div class="result-item">Auditory: ${auditivoSum}</div>
                <div class="result-item">Digital: ${digitalSum}</div>
				
                <h4 style="margin-top: 20px;">Interpretation:</h4>
                                        
                     
                        <p><strong>Visual profile: the language through colors and images</strong> - You learn by seeing, so the language needs to feel like a “movie” or a “map”. You tend to daydream and create mental images to better understand information. When learning a new language, your mind works like a movie and needs to “see” how words are written and organized in order to connect them. <br><br>
						
Characteristics: you are a quick thinker, appreciate order and beauty, and have a photographic memory. When practicing the language, you prefer to read what the teacher is saying to confirm what he heard.
Tips to speed up your progress with language practice: watch movies and TV shows with subtitles in your target language. Use mind maps, flashcards with images (instead of just focusing on the Portuguese translation), and make good use of colored pens to highlight verb tenses and new vocabulary. Keep your study space organized! <br><br>

Practical tips and examples:<br>
colors – highlight verbs in one color and nouns in another;<br><br>
mind maps – draw the grammar rules instead of just writing them down;<br><br>
flash cards with pictures – don't write the translation for the word "apple"; use a picture of an apple instead;<br>
subtitles – watch everything with English subtitles to "see" the sound;<br><br>
environment – study in an organized place because visual clutter is distracting.
</p>
                        
                        
                        <p><strong>Kinesthetic profile: the language through movement and feeling</strong> - You learn by doing, because you need to “live, touch, and feel” the language through your body and emotions. Learning is directly connected to movement, touch, and physical sensations. You are sensitive to your surroundings and need to experience and put into practice what you are studying so that the content makes sense, rather than relying on purely theoretical methods. <br><br>
						
Characteristics: you prefer comfort to beauty, speak more slowly, and value human contact. You need to feel that what you are learning has real-life use in order to practice the language. <br><br>

Tips to speed up your progress with language practice: put the language in motion! Study while walking or use physical gestures when learning action verbs. Do role-plays that simulate real-life situations, such as ordering a coffee or going through immigration. Also, prefer writing summaries by hand in a notebook, because the physical act of writing helps your brain retain the content. <br><br>

Practical tips and examples: <br>
hands-on learning – learn action verbs by acting them out through movement (when learning “eat,” make the gesture of eating); <br><br>
meaningful memories – create sentences (using the structure you are learning) that remind you of facts and events and trigger some positive feeling (joy, luck, confidence, etc.) or negative feeling (sadness, fear, embarrassment, etc.); <br><br>
drama / role-play – simulate real-life situations, such as ordering a coffee or doing an interview, while moving around the space; <br><br>
active study – try reviewing vocabulary while walking or doing light physical activity. Write by hand, because the movement of writing on paper helps you retain more than typing.
</p>
                        
                        <p><strong>Auditory profile: the language through sounds and rhythms
</strong> - You learn by listening and retain information through rhythm and repeated sounds. You process information mainly through sounds, rhythm, and intonation. You have an excellent memory for conversations and a natural ability to pick up the accent and the “melody” of a new language. <br><br>

Characteristics: you speak in a moderate tone, enjoy discussing problems, remember phrases that were said years ago, and you also focus on pronunciation and accent. <br><br>

Tips to speed up your progress with language practice: immerse yourself in podcasts, audiobooks, and songs in the target language. Always read texts aloud so that you can hear your own pronunciation. Practice repetition techniques by listening to a native speaker and repeating the sentence right after, imitating the tone. Because you are sensitive to sounds, try to study in quiet environments. <br><br>

Practical tips and examples: <br><br>
reading aloud – you need to hear your own voice reading; <br><br>
shadowing – listen to a native speaker and repeat after, imitating the rhythm; <br><br>
podcasts and audios – prefer listening to explanations than reading long texts; <br><br>
quiet environment – background noise distracts you a lot. If it is noisy, use headphones with nature sounds or soft classical music.
</p>
                        
                        
                        <p><strong>Auditory Digital profile: the language through logic and reflection
:</strong> - You learn by understanding the logic behind things and need the pieces of the “puzzle” to fit together. You rely heavily on inner dialogue and have an analytical, rational mind. It is not enough to simply repeat a sentence in the new language; you need to understand the logic, the patterns, and the “why” behind the rule. <br><br>

Characteristics: you like facts, rules, and solid foundations. You have a constant inner dialogue (“Does this make sense?”). <br><br>

Tips to speed up your progress and language practice: try to figure out the grammatical structure, origin and formation of words, such as the use of prefixes and suffixes. Create logical charts comparing Portuguese with the new language. Read informative texts and explain the content to yourself mentally. Focus on recognizing the patterns of the language instead of just trying to memorize isolated lists. <br><br>

Practical tips and examples: <br><br>
rule comprehension – try to figure out the “why” behind that grammatical structure instead of just memorizing it; <br><br>
exercise solving – test questions and logic-based exercises in English are great for you; <br><br>
organized thinking – make lists of pros and cons about a topic in the language you are learning; <br><br>
meditation and focus – practice staying calm to quiet excessive inner dialogue and focus on one task at a time. <br><br>
</p>
                        
                        
                        <p>Regardless of your result, the golden tip is this: use your dominant sense to learn and the others to reinforce it. Effective learning happens when you stop fighting against your natural way of being. Now that you know your preferred representational system, choose two or more tips from this e-book and apply them to your English study routine today!</p>
                    </div>
                `;

            } catch (error) {
                alert(error.message);
                console.error("Erro:", error);
            }
        }
