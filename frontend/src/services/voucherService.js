import axios from 'axios'
import API_BASE_URL from './apiConfig'

export async function checkVoucher(flightNumber, date) {
  const res = await axios.post(`${API_BASE_URL}/check`, { flightNumber, date })
  return res.data
}

export async function generateVoucher({ name, id, flightNumber, date, aircraft }) {
  const res = await axios.post(`${API_BASE_URL}/generate`, {
    name,
    id,
    flightNumber,
    date,
    aircraft,
  })
  return res.data
}
