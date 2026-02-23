<?php
namespace App\Database\Seeds;
class PegawaiTableSeeder extends \CodeIgniter\Database\Seeder
{
/**
* Run the database seeds.
*
* @return void
*/
public function run()
{
$data = [
[
'nip' => '2021010101',
'nama_pegawai' => 'Steve Grant Rogers',
'alamat' => 'Manhattan, NY No. 405',
'telp' => '08123456789',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Manhattan',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010102',
'nama_pegawai' => 'Thor Odinson',
'alamat' => 'Asgard, Cave No. 179',
'telp' => '08123456788',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Asgard',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010103',
'nama_pegawai' => 'Anthony Edward Stark',
'alamat' => 'Long Island, NY No. 103',
'telp' => '08123456787',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Long Island',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010104',
'nama_pegawai' => 'Nicholas Josep Fury Jr.',
'alamat' => 'Atlanta, Georgia No. 1',
'telp' => '08123456786',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Atlanta',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010105',
'nama_pegawai' => 'Robert Bruce Banner',
'alamat' => 'Dayton, Ohio No. 185',
'telp' => '08123456785',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Dayton',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010106',
'nama_pegawai' => 'Natalia Alianovna Romanova',
'alamat' => 'Stalingrad No.804',
'telp' => '08123456784',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Stalingrad',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010107',
'nama_pegawai' => 'Clinton Francis Barton',
'alamat' => 'Waverly Lowa No. 902',
'telp' => '08123456783',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Waverly',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010108',
'nama_pegawai' => 'Wanda Maximoff',
'alamat' => 'Westview NJ No. 2800',
'telp' => '08123456782',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Westview',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010108',
'nama_pegawai' => 'Vision',
'alamat' => 'Westview NJ No. 2800',
'telp' => '08123456781',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Westview',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010109',
'nama_pegawai' => 'Henry Pym',
'alamat' => 'LA No 181',
'telp' => '08123456780',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'LA',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010110',
'nama_pegawai' => 'Scott Lang',
'alamat' => 'Rhinebeck, NY No. 604',
'telp' => '08123456779',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Rhinebeck',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Laki-laki',
'pendidikan' => 'SMA'
],
[
'nip' => '2021010111',
'nama_pegawai' => 'Gamora Zen Whoberi Ben Titan',
'alamat' => 'Zen-Whoberis No. 116',
'telp' => '08123456778',
'created_at' => date('Y-m-d H:i:s'),
'updated_at' => date('Y-m-d H:i:s'),
'tempat_lahir' => 'Zen-Whoberis',
'tanggal_lahir' => '2021-01-01',
'jenis_kelamin' => 'Perempuan',
'pendidikan' => 'SMA'
]
];
$this->db->table('pegawai')->insertBatch($data);
}
}