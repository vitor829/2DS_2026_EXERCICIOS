<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratório das Portas Lógicas</title>
    <style>
        :root {
            --bg-color: #1e1e2e;
            --panel-bg: #252538;
            --text-color: #cdd6f4;
            --accent-on: #f9e2af; /* Cor da lâmpada acesa (amarelo) */
            --accent-off: #45475a; /* Cor apagada */
            --wire-on: #a6e3a1; /* Fio ativo (verde) */
            --wire-off: #f38ba8; /* Fio inativo (vermelho) */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin: 0;
        }

        h1 {
            margin-bottom: 30px;
            color: #cba6f7;
        }

        .game-container {
            display: flex;
            flex-direction: column;
            gap: 40px;
            width: 100%;
            max-width: 600px;
        }

        .gate-card {
            background-color: var(--panel-bg);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            margin-top: 0;
            font-size: 1.2rem;
            letter-spacing: 2px;
        }

        /* Área de Interação */
        .circuit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
            width: 100%;
        }

        .inputs {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* Customizando os Switches (Inputs) */
        .switch-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .switch-label input {
            display: none; /* Esconde o checkbox padrão */
        }

        .btn {
            width: 50px;
            height: 26px;
            background-color: var(--wire-off);
            border-radius: 13px;
            position: relative;
            transition: 0.3s;
        }

        .btn::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: 0.3s;
        }

        /* Quando o input estiver checado (Ligado) */
        input:checked + .btn {
            background-color: var(--wire-on);
        }

        input:checked + .btn::after {
            left: 27px;
        }

        /* Desenho da Porta Lógica (Representação Visual) */
        .gate-display {
            border: 3px solid #89b4fa;
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.5rem;
            background-color: #11111b;
            min-width: 80px;
            text-align: center;
        }

        /* Lâmpada de Output */
        .output-lamp {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--accent-off);
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: #11111b;
            font-weight: bold;
        }

        /* LÓGICA DO JOGO UTILIZANDO SELETORES CSS */

        /* 1. Porta AND: Acende apenas se A E B estiverem marcados */
        #and-a:checked ~ #and-b:checked ~ .circuit .output-lamp {
            background-color: var(--accent-on);
            box-shadow: 0 0 25px var(--accent-on);
        }

        /* 2. Porta OR: Acende se A OU B (ou ambos) estiverem marcados */
        #or-a:checked ~ .circuit .output-lamp,
        #or-b:checked ~ .circuit .output-lamp {
            background-color: var(--accent-on);
            box-shadow: 0 0 25px var(--accent-on);
        }

        /* 3. Porta XOR: Acende se APENAS UM estiver marcado (A diferente de B) */
        /* Se A estiver ativo e B não estiver ativo */
        #xor-a:checked ~ :not(#xor-b):not(:checked) ~ .circuit .output-lamp {
            background-color: var(--accent-on);
            box-shadow: 0 0 25px var(--accent-on);
        }
        /* Se B estiver ativo e A não estiver ativo */
        #xor-b:checked ~ .circuit .output-lamp {
            background-color: var(--accent-on);
            box-shadow: 0 0 25px var(--accent-on);
        }
        /* Regra para anular se AMBOS do XOR estiverem ativos (XOR com A e B ligados = Desliga) */
        #xor-a:checked ~ #xor-b:checked ~ .circuit .output-lamp {
            background-color: var(--accent-off);
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
        }

    </style>
</head>
<body>

    <h1>Laboratório de Portas Lógicas (CSS Only)</h1>

    <div class="game-container">

        <div class="gate-card">
            <h2>PORTA AND (E)</h2>
            <input type="checkbox" id="and-a" style="display:none;">
            <input type="checkbox" id="and-b" style="display:none;">
            
            <div class="circuit">
                <div class="inputs">
                    <label for="and-a" class="switch-label">Entrada A <div class="btn"></div></label>
                    <label for="and-b" class="switch-label">Entrada B <div class="btn"></div></label>
                </div>
                <div class="gate-display">AND</div>
                <div class="output-lamp">OUT</div>
            </div>
            <p>A lâmpada só acende se <b>A e B</b> forem verdadeiros (1).</p>
        </div>

        <div class="gate-card">
            <h2>PORTA OR (OU)</h2>
            <input type="checkbox" id="or-a" style="display:none;">
            <input type="checkbox" id="or-b" style="display:none;">
            
            <div class="circuit">
                <div class="inputs">
                    <label for="or-a" class="switch-label">Entrada A <div class="btn"></div></label>
                    <label for="or-b" class="switch-label">Entrada B <div class="btn"></div></label>
                </div>
                <div class="gate-display">OR</div>
                <div class="output-lamp">OUT</div>
            </div>
            <p>A lâmpada acende se <b>A ou B</b> (ou ambos) forem verdadeiros (1).</p>
        </div>

        <div class="gate-card">
            <h2>PORTA XOR (OU EXCLUSIVO)</h2>
            <input type="checkbox" id="xor-a" style="display:none;">
            <input type="checkbox" id="xor-b" style="display:none;">
            
            <div class="circuit">
                <div class="inputs">
                    <label for="xor-a" class="switch-label">Entrada A <div class="btn"></div></label>
                    <label for="xor-b" class="switch-label">Entrada B <div class="btn"></div></label>
                </div>
                <div class="gate-display">XOR</div>
                <div class="output-lamp">OUT</div>
            </div>
            <p>A lâmpada acende se as entradas forem <b>diferentes</b>.</p>
        </div>

    </div>

</body>
</html>