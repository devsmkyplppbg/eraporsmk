export const paginationMeta = (options, total) => {
  const start = (options.page - 1) * options.itemsPerPage + 1
  const end = Math.min(options.page * options.itemsPerPage, total)
  
  return total === 0 ? 'Tidak ada data' : `Menampilkan ${start} sampai ${end} dari ${total} data`
}
