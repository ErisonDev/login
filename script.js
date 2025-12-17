// Seleciona o container onde as tarefas ficarão
const taskList = document.getElementById("task-list");

// Função para criar uma nova tarefa
function addTask() {
    const title = prompt("Título da tarefa:");
    if (!title) return;

    const description = prompt("Descrição da tarefa:");
    if (!description) return;

    createTaskCard(title, description);
}

// Função para criar HTML de uma task
function createTaskCard(title, description) {
    const card = document.createElement("div");
    card.className = "task-card";

    card.innerHTML = `
        <h2>${title}</h2>
        <p>${description}</p>

        <div class="icons">
            <span class="edit">✏️</span>
            <span class="delete">🗑️</span>
        </div>
    `;

    // Botão Editar
    card.querySelector(".edit").addEventListener("click", () => {
        const newTitle = prompt("Novo título:", title);
        const newDesc = prompt("Nova descrição:", description);

        if (newTitle) card.querySelector("h2").textContent = newTitle;
        if (newDesc) card.querySelector("p").textContent = newDesc;
    });

    // Botão Deletar
    card.querySelector(".delete").addEventListener("click", () => {
        if (confirm("Deseja excluir esta tarefa?")) {
            card.remove();
        }
    });

    taskList.appendChild(card);
}

