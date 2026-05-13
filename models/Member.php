<?php
class Member
{
	//member1 variabel
	private $koneksi;

	//member2 konstruktor
	public function __construct()
	{
		global $dbh; //memanggil variabel di file lain
		$this->koneksi = $dbh;
	}

	//member3 fungsionalitas
	public function cekLogin($data)
	{
		$sql = "SELECT * FROM member 
            WHERE username = ? 
            AND password = SHA1(?)";

		$ps = $this->koneksi->prepare($sql);
		$ps->execute($data);

		return $ps->fetch(PDO::FETCH_ASSOC);
	}

	public function getMember($id)
	{
		$sql = "SELECT * FROM member WHERE id = ?";
		//PDO prepare statement
		$ps = $this->koneksi->prepare($sql);
		$ps->execute([$id]);
		$rs = $ps->fetch();
		return $rs;
	}

	public function index()
	{
		return $this->koneksi->query("SELECT * FROM member ORDER BY id ASC");
	}

	public function simpan($data)
	{
		$sql = "INSERT INTO member (fullname, username, password, role, foto)
            VALUES (?, ?, SHA1(?), ?, ?)";
		$ps = $this->koneksi->prepare($sql);
		return $ps->execute($data);
	}

public function ubah($data, $withPassword = true)
{
    if ($withPassword) {
        $sql = "UPDATE member 
                SET fullname=?, username=?, password=SHA1(?), role=?, foto=? 
                WHERE id=?";
    } else {
        $sql = "UPDATE member 
                SET fullname=?, username=?, role=?, foto=? 
                WHERE id=?";
    }

    $ps = $this->koneksi->prepare($sql);
    return $ps->execute($data);
}
	public function hapus($id)
	{
		$sql = "DELETE FROM member WHERE id=?";
		$ps = $this->koneksi->prepare($sql);
		return $ps->execute([$id]);
	}
}
