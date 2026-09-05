export async function getApi() {
    const resp = await fetch('/products');
    const json = await resp.json();
    return json;
}