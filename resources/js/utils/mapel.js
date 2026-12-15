// Satu mapel bisa punya beberapa baris pembelajaran dalam satu rombel (PKL: induk + satu per guru pembimbing).
// Filter butuh satu entri per mapel, bukan per baris pembelajaran.
export const unikMapel = items => items.filter((item, i, arr) => arr.findIndex(x => x.mata_pelajaran_id === item.mata_pelajaran_id) === i)
