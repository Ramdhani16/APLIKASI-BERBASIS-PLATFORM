<?php

/** Parent: data dan perilaku yang dimiliki setiap anggota civitas akademika. */
class CivitasAkademika
{
    public function __construct(
        protected string $nama,
        protected string $email
    ) {}

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    /** Di-override oleh subclass. */
    public function labelIdentitas(): string
    {
        return $this->nama;
    }

    /** Diwarisi apa adanya; memanggil labelIdentitas() milik object yang sedang berjalan. */
    public function kontak(): string
    {
        return $this->labelIdentitas() . ' <' . $this->email . '>';
    }
}
