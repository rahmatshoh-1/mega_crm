<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $data = [
            [
                'name' => 'Бахром ',
                'surname' => 'Холматов',
                'position' => 'UX/UI дизайнер  /  Lead Designer  /  Co-founder',
                'avatar' => '/inner_pages/assets/imgs/about/team/1.png',
                'sort_order' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Дони ',
                'surname' => 'Сангинов',
                'position' => 'Визуальный дизайнер  /  Design Lead  /  Co-founder',
                'avatar' => '/inner_pages/assets/imgs/about/team/2.png',
                'sort_order' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Мехроб ',
                'surname' => 'Давлатов',
                'position' => 'iOS разработчик  / Tech Lead  /  Co-founder',
                'avatar' => '/inner_pages/assets/imgs/about/team/3.png',
                'sort_order' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Дарья ',
                'surname' => 'Зуева',
                'position' => 'UX/UI дизайнер  /  Lead Designer  /  Co-founder',
                'avatar' => '/inner_pages/assets/imgs/about/team/4.png',
                'sort_order' => 4,
                'status' => 'active',
            ],
            [
                'name' => 'Азиз  ',
                'surname' => 'Саъдиев',
                'position' => 'Менеджер по работе с клиентами  /  Head of Sales',
                'avatar' => '/inner_pages/assets/imgs/about/team/5.png',
                'sort_order' => 5,
                'status' => 'active',
            ],
            [
                'name' => 'Солор  ',
                'surname' => 'Ибодуллоев',
                'position' => 'UX/UI Designer  /  Team Lead',
                'avatar' => '/inner_pages/assets/imgs/about/team/6.png',
                'sort_order' => 6,
                'status' => 'active',
            ],
            [
                'name' => 'Тахмина  ',
                'surname' => 'Давлатова',
                'position' => 'iOS разработчик',
                'avatar' => '/inner_pages/assets/imgs/about/team/7.png',
                'sort_order' => 7,
                'status' => 'active',
            ],
            [
                'name' => 'Сухайл ',
                'surname' => 'Элчибеков',
                'position' => 'iOS разработчик',
                'avatar' => '/inner_pages/assets/imgs/about/team/8.png',
                'sort_order' => 8,
                'status' => 'active',
            ],
            [
                'name' => 'Илхом ',
                'surname' => 'Рахимов',
                'position' => 'Android разработчик',
                'avatar' => '/inner_pages/assets/imgs/about/team/9.png',
                'sort_order' => 9,
                'status' => 'active',
            ],
            [
                'name' => 'Михаил ',
                'surname' => 'Зуев',
                'position' => 'Android разработчик',
                'avatar' => '/inner_pages/assets/imgs/about/team/10.png',
                'sort_order' => 10,
                'status' => 'active',
            ],
            [
                'name' => 'Умед ',
                'surname' => 'Ш.',
                'position' => 'Визуальный дизайнер',
                'avatar' => '/inner_pages/assets/imgs/about/team/11.png',
                'sort_order' => 11,
                'status' => 'active',
            ],
            [
                'name' => 'Шухрат ',
                'surname' => 'Сафоев',
                'position' => 'Frontend-разработчик  /  Team Lead',
                'avatar' => '/inner_pages/assets/imgs/about/team/12.png',
                'sort_order' => 12,
                'status' => 'active',
            ],
            [
                'name' => 'Далершо ',
                'surname' => 'Рахматов',
                'position' => 'Backend разработчик  /  Team Lead',
                'avatar' => '/inner_pages/assets/imgs/about/team/13.png',
                'sort_order' => 13,
                'status' => 'active',
            ],
            [
                'name' => 'Рахматшох ',
                'surname' => 'Рахмонов',
                'position' => 'Веб-разработчик  /  Team Lead',
                'avatar' => '/inner_pages/assets/imgs/about/team/14.png',
                'sort_order' => 14,
                'status' => 'active',
            ],
        ];

        foreach ($data as $value) {
            Team::create($value);
        }
    }
}
