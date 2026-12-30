public function run(): void
{
    User::updateOrCreate(
        ['username' => 'admin'],
        [
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]
    );

    User::updateOrCreate(
        ['username' => 'petugas'],
        [
            'password' => Hash::make('123'),
            'role' => 'petugas',
        ]
    );

    $this->call([
        LayananSeeder::class,
    ]);
}