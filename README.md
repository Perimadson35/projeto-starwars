# 🌌 Projeto Star Wars - Catálogo de Filmes

Este projeto foi desenvolvido para fãs da saga **Star Wars**, permitindo explorar informações detalhadas sobre os filmes, incluindo títulos, diretores, sinopses (em português e inglês) e outras curiosidades.  

A ideia principal é consumir a **[SWAPI (Star Wars API)](https://swapi.dev/)** para obter dados oficiais da franquia e apresentá-los de forma interativa e amigável ao usuário. Além disso, foram feitas melhorias com traduções manuais para títulos e sinopses em português, tornando a experiência mais completa para o público brasileiro.  

---

## 🚀 Funcionalidades

- 📖 **Listagem de todos os filmes Star Wars** com título, episódio e diretor.  
- 🌍 **Suporte a idiomas**: escolha entre **português** e **inglês**.  
- 📝 **Sinopses traduzidas**: em português, já incluídas manualmente no sistema.  
- 🎬 Página de **detalhes do filme**, exibindo:
  - Nome do diretor  
  - Ano de lançamento  
  - Sinopse (PT/EN)  
  - Informações adicionais  
- 📱 **Design responsivo**, podendo ser acessado no computador ou celular.  

---

## 🛠️ Tecnologias utilizadas

- **PHP 8+** → backend e renderização dinâmica.  
- **SWAPI (Star Wars API)** → fonte oficial de dados.  
- **HTML5 + CSS3** → estrutura e estilização.  
- **JavaScript** → melhorias de interação e troca de idioma.  

---

## Estrutura de Pastas

```bash
📦 star-wars-filmes
┣ 📜 index.php         # Página inicial com a listagem dos filmes
┣ 📜 detalhes.php      # Página de detalhes do filme
┣ 📜 filmes.php        # Lógica de consumo da API + traduções PT/EN
┣ 📜 SwapiService.php  # Serviço responsável por conectar na SWAPI
┣ 📂 assets            # Imagens, CSS e JS
┗ 📜 README.md         # Documentação do projeto


---

## 🌐 Idiomas

O sistema funciona em **dois idiomas**:  

- 🇧🇷 **Português** → Títulos e sinopses traduzidas manualmente.  
- 🇺🇸 **Inglês** → Dados originais da SWAPI.  

A troca de idioma pode ser feita diretamente na interface do sistema, sem complicações.

---

## 📖 Exemplo de Sinopses (PT)

Exemplo das sinopses traduzidas já inclusas no código:  

- **Episódio I - A Ameaça Fantasma**:  
  "Há agitação no Senado Galáctico. Vários sistemas estelares declararam sua intenção de deixar a República..."  

- **Episódio IV - Uma Nova Esperança**:  
  "É um período de guerra civil. Naves rebeldes, atacando de uma base secreta..."  

- **Episódio VI - O Retorno de Jedi**:  
  "Luke Skywalker retornou ao seu planeta natal, Tatooine, em uma tentativa ousada..."  

---

## ⚙️ Como rodar o projeto

1. Clone este repositório:
   ```bash
   git clone https://github.com/seuusuario/star-wars-filmes.git

cd star-wars-filmes

php -S localhost:8000

http://localhost:8000

____

👨‍💻 Autor

Desenvolvido por Perimadson Araujo Machado. 💻✨
Projeto criado para estudos, aprendizado em PHP, APIs e consumo de dados em múltiplos idiomas.
