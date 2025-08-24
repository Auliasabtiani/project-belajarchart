<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use ArielMejiaDev\LarapexCharts\SiswaModel;



class MonthlyUsersChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\BarChart
    {
        return $this->chart->BarChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan X MPLB')
        ->addData('Uang Saku', [50000, 60000, 70000])
        ->addData('', [0, 0, 0])
        ->setColors(['#ffc63b', '#ffffff'])
        ->setLabels(['Siti Muflikhah X MPLB 2', 'Khusnul Zulfa Akhadiyah X MPLB 2', 'Kesya julaekhah X MPL 3'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
                
    }

    public function putri(): \ArielMejiaDev\LarapexCharts\BarChart
    {
        return $this->chart->BarChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan X PPLG')
        ->addData('Uang Saku', [70000, 100000, 100000])
        ->addData('', [0, 0, 0])
        ->setColors(['#ff6384', '#ffffff'])
        ->setLabels(['Tantra Cahyo Pratama X PPLG 2', 'Linerdo Agastha Faurenza X PPLG 2', 'Yusuf Khozinatul Fadli X PPLG 2'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
                
    }

    public function farza(): \ArielMejiaDev\LarapexCharts\BarChart
    {
        return $this->chart->BarChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan X AKL')
        ->addData('Uang Saku', [200000, 50000, 70000])
        ->addData('', [0, 0, 0])
        ->setColors(['#0057ff', '#ffffff'])
        ->setLabels(['Meygan Jasuna X AKL 1', 'Margareta Putri Agustina X AKL 1', 'Maulida Enzelia X AKL 1'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
                
    }



    
    public function pm(): \ArielMejiaDev\LarapexCharts\AreaChart
    {
        return $this->chart->areaChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan XI MPLB')
        ->addData('Uang Saku', [0, 50000, 100000, 50000, 60000])
        ->setColors(['#2ccdc9'])
        ->setXAxis(['', 'Azza Fauzia Ramadhani XI MPLB 3', 'Dewi Nur Septatyani XI MPLB 3', 'Khoirotun Nisa XI MPLB 2'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
        
    }

    public function pm2(): \ArielMejiaDev\LarapexCharts\AreaChart
    {
        return $this->chart->areaChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan XI AKL')
        ->addData('Uang Saku', [0, 100000, 75000, 100000])
        ->setColors(['#0000A0'])
        ->setXAxis(['', 'Wahyu Setya Mulya XI AKL 2', 'Faila Angun Pratiwi XI AKL 2', 'Lunna Septatyani XI AKL 1'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
        
    }

    public function pm3(): \ArielMejiaDev\LarapexCharts\AreaChart
    {
        return $this->chart->areaChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan XI PPLG')
        ->addData('Uang Saku', [0, 150000, 100000, 100000])
        ->setColors(['#80effe'])
        ->setXAxis(['', 'Ananda Nasywa Zafirah XI PPLG B', 'Uzlifatul Farza XI PPLG B', 'Ieke Nilam Febriani XI PPLG B'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
        
    }

    
    public function pplg(): \ArielMejiaDev\LarapexCharts\LineChart
    {
        return $this->chart->lineChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan XII RPL')
        ->addData('Uang Saku', [0, 100000, 50000, 50000, 70000])
        ->addData('', [0, 0, 0, 0, 0])
        ->setColors(['#808080', '#000000'])
        ->setXAxis(['', 'Diva Novianti XII RPL 1', 'Muhammad Fito Rayhan XII RPL 1', 'Achmad Novian Ardiansyah XII RPL 1', 'Ryhan XII RPL'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
                
    }

    public function pplg2(): \ArielMejiaDev\LarapexCharts\LineChart
    {
        return $this->chart->lineChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan XII AKL')
        ->addData('Uang Saku', [0, 50000, 100000, 80000])
        ->addData('', [0, 0, 0, 0])
        ->setColors(['#feb019', '#000000'])
        ->setXAxis(['', 'Anggun Zulia Prasetya XII AKL 1', 'Dea Ayuk Monikasari XII AKL 1', 'Ayu Nurmala Sari XII AKL 1'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
                
    }

    public function pplg3(): \ArielMejiaDev\LarapexCharts\LineChart
    {
        return $this->chart->lineChart()
        ->setTitle('Survey Uang Saku Siswa Smkn 1 Bangsri')
        ->setSubtitle('Jurusan XII OTKP')
        ->addData('Uang Saku', [0, 15000, 50000, 50000])
        ->addData('', [0, 0, 0, 0])
        ->setColors(['#ff6384', '#000000'])
        ->setXAxis(['', 'Amelia Intan XII OTKP 2', 'Ani Setyawati XII OTKP 1', 'Sinta Arema XII OTKP 1'])
        ->setFontFamily('DM Sans')
        ->setFontColor('#000000');
                
    }


    public function pizza(): \ArielMejiaDev\LarapexCharts\PolarAreaChart
    {
        return $this->chart->polarAreaChart()
        ->setTitle('DATA UANG SAKU SISWA DI MASING-MASING KELAS SMKN 1 BANGSRI')
        ->setSubtitle('Data Rata-Rata Uang Saku Mingguan Siswa 2024')
        ->addData([8555, 91667, 72778, 2250000, 83333])
        ->setLabels(['RATA RATA X', 'RATA RATA XI', 'RATA RATA XII', 'TOTAL', 'RATA RATA KESELURUHAN X,XI,XII']);
        
    }

}
