# Desafio OIDC – Ecossistema de Identidade

## Objetivo
Construir um ambiente mínimo reprodutível para experimentos com confiança, risco e agentes, focando em tomada de decisão técnica, clareza de raciocínio e capacidade de aprendizado.

## Estrutura do Projeto

- **Dois domínios administrativos independentes:**
  - Cada domínio possui:
    - Um Provedor de Identidade (IdP) baseado em OpenID Connect (Keycloak)
    - Um Provedor de Serviço (SP) simples, conectado ao IdP via OIDC
- **Infraestrutura:**
  - Todos os serviços sobem com `docker-compose up`
  - Containers dos IdPs e dos SPs
- **Autenticação:**
  - Usuários humanos autenticam com usuário e senha via OIDC
  - Tokens emitidos ao SP contêm:
    - Identificador do sujeito
    - Identificador do domínio
    - Informações para auditoria

## Pipeline CI/CD (GitLab)

- Pipeline automatizada (`.gitlab-ci.yml`):
  - Sobe o ambiente
  - Executa testes automatizados
  - Valida:
    - Login OIDC bem-sucedido
    - Consumo de token por um SP

## Critérios de Avaliação

- **Aprendizado de padrões:** Entendimento de OIDC, federação, SSF ou agentes
- **Raciocínio sobre confiança:** Modelagem de risco, revogação e limites
- **Qualidade técnica:** Código organizado, reprodutível e funcional
- **Escrita técnica:** Clareza ao explicar decisões e trade-offs
- **Autonomia:** Escolhas conscientes, mesmo que incompletas

## Decisões Técnicas e Trade-offs

- Optei por Keycloak para IdP pela robustez e suporte nativo ao OIDC.
- Os SPs foram implementados em PHP para simplicidade e fácil integração.
- Cada domínio é totalmente isolado (configuração, arquivos, containers).
- O pipeline CI/CD valida o login e o consumo de tokens, garantindo reprodutibilidade.
- Documentação e scripts priorizam clareza e autonomia.

## Como rodar o projeto

1. Instale Docker e Docker Compose.
2. Execute:
   ```sh
   docker-compose up
   ```
3. Os serviços estarão disponíveis nas portas configuradas.
4. Para testes automatizados, basta fazer push para o GitLab e acompanhar o pipeline.

## Observações

- O projeto não busca perfeição, mas consistência e clareza.
- As especificações são abertas para estimular autonomia e raciocínio.
- Decisões técnicas são explicadas neste README e nos comentários do código.

---

> Este projeto foi desenvolvido como parte de um desafio de pesquisa aplicada, focando em aprendizado, tomada de decisão e clareza técnica.
