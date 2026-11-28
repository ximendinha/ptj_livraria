const modal = document.getElementById("modal-editar");

document.querySelectorAll(".btn-editar").forEach((botao) => {
    botao.addEventListener("click", () => {
    modal.querySelector('[name="id"]').value = botao.dataset.id;
    modal.querySelector('[name="titulo"]').value = botao.dataset.titulo;
    modal.querySelector('[name="autor"]').value = botao.dataset.autor;
    modal.querySelector('[name="valor"]').value = botao.dataset.valor;
    modal.querySelector('[name="quantidade"]').value = botao.dataset.quantidade;
    modal.showModal();
  });
});

document.getElementById("fechar-modal").addEventListener("click", () => {
  modal.close();
});

const modalExcluir = document.getElementById("modal-excluir");

document.querySelectorAll(".btn-excluir").forEach((botao) => {
  botao.addEventListener("click", () => {
    modalExcluir.querySelector('[name="id"]').value = botao.dataset.id;
    document.getElementById("excluir-titulo").textContent = botao.dataset.titulo;
    modalExcluir.showModal();
  });
});

document.getElementById("cancelar-excluir").addEventListener("click", () => {
  modalExcluir.close();
});