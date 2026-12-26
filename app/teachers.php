<?php
require __DIR__.'/module.php';
render_module($pdo, 'Data Guru', 'teachers', ['nip' => ['label' => 'NIP / NUPTK', 'type' => 'text', 'required' => false], 'name' => ['label' => 'Nama Guru', 'type' => 'text', 'required' => true], 'subject' => ['label' => 'Mata Pelajaran', 'type' => 'text', 'required' => false], 'phone' => ['label' => 'No. HP', 'type' => 'text', 'required' => false], 'email' => ['label' => 'Email', 'type' => 'email', 'required' => false]]);
