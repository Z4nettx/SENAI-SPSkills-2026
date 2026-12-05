export async function getApi(endpoint) {
    try {
        const resp = await fetch(endpoint)
        if (!resp.ok) {
            throw new Error('Erro ao buscar API: ' + resp.status)
        }
        const dados = await resp.json()
        return dados;
    } catch (e) {
        console.error(e.message);
    }
}