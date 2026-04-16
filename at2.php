<form action="at2.php" method="POST">
    <label for="ambiente">Tamanho do Ambiente:</label>
    <select name="ambiente" id="ambiente" required>
        <option value="">-- Selecione --</option>
        <option value="residencial">Casa \ Aparamento</option>
        <option value="pequeno_escritorio"> Pequeno Escritorio (Até 15 funcionários)</option>
        <option value="data_center">Data Center Corporativo</option>
    </select>
    <br><br>
    <button type="submit">Ver Recomendação</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"]== "POST") {
    $ambiente = $_POST["ambiente"];
    switch ($ambiente) {
        case "residencial":
        echo "Equipamento Indicado: Roteador Wireless (SOHO). 
Para ambientes residenciais, um roteador Wi-Fi padrão é suficiente para conectar smartphones, TVs e notebooks;";
    break;
        case "pequeno_escritorio":
        echo "Equipamento Indicado: Switch Gerenciável de 24 Portas.
Para um escritório, recomendamos o uso de um Switch para conectar os computadores via cabo, garantindo estabilidade e segurança na rede local (LAN).";
   break; 
        case "data_center":
        echo "Equipamento Indicado: Roteador de Borda e Switch Layer 3.
Para Data Centers, é necessária uma infraestrutura robusta com equipamentos de alta capacidade para lidar com grande tráfego de dados e roteamento avançado.";
   break;
       default;
       echo "Seleção invalida, por favor escolha um ambiente válido."; 
    }
}
     ?>