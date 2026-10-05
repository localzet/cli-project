<?php

/**
 * @package     Localzet cli-project
 * @link        https://github.com/localzet/cli-project
 * @author      Ivan Zorin <creator@localzet.com>
 * @copyright   Copyright (c) 2026 Localzet Group (Localzet contributions)
 * @license     https://www.gnu.org/licenses/agpl-3.0 GNU Affero General Public License v3.0
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the GNU Affero General Public License as published by the
 * Free Software Foundation, either version 3, or any later version.
 * This program is distributed without any warranty; see the license.
 * A copy is available at <https://www.gnu.org/licenses/>.
 * Questions: <creator@localzet.com>.
 *
 * Original copyright and license notices below remain applicable.
 */


namespace Commands;

use Composer\InstalledVersions;
use localzet\Console\Commands\Command;
use Phar;
use RuntimeException;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class BuildCommand extends Command
{
    protected static string $defaultName = 'build';
    protected static string $defaultDescription = 'Упаковать проект в PHAR';

    protected ?string $input_dir = '';
    protected ?string $output_dir = '';

    protected string $exclude_pattern = '#^(?!.*(composer.json|/.github/|/.idea/|/.git/|/.setting/|/vendor-bin/|/dist/))(.*)$#';
    protected array $exclude_files = ['.env', 'LICENSE', 'composer.json', 'composer.lock'];
    protected array $exclude_commands = ['BuildCommand'];

    protected string $phar_alias = 'cli';
    protected string $phar_filename = 'cli.phar';
    protected string $bin_filename = 'cli.phar';
    protected string $phar_stub = 'master';

    protected int $signature_algorithm = Phar::SHA512;
    protected string $private_key_file = '';

    protected ?string $phar_file = null;

    protected function configure(): void
    {
        if (!$this->config('build')) $this->setHidden();

        $this->input_dir = $this->config('build.input_dir', realpath(InstalledVersions::getRootPackage()['install_path']));
        $this->output_dir = $this->config('build.output_dir', rtrim($this->input_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'dist');

        $this->phar_stub = $this->config('build.phar_stub', $this->phar_stub);
        $this->phar_file = rtrim($this->output_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $this->phar_filename;

        $this->exclude_files = $this->config('build.exclude_files', array_unique($this->exclude_files + [$this->phar_filename, $this->bin_filename]));
        $this->exclude_pattern = $this->config('build.exclude_pattern', $this->exclude_pattern);
        $this->exclude_commands = $this->config('build.exclude_commands', array_unique($this->exclude_commands));

        $this->signature_algorithm = $this->config('build.signature_algorithm', $this->signature_algorithm);
        $this->private_key_file = $this->config('build.private_key_file', $this->private_key_file);
    }

    protected function initialize(InputInterface $input, OutputInterface $output)
    {
        if (!$this->input_dir || !is_dir($this->input_dir)) throw new RuntimeException('Для сборки нужен каталог с входными данными (build.input_dir)');
        if (!$this->output_dir) throw new RuntimeException('Для сборки нужен каталог для выходных данных (build.output_dir)');
        if (!$this->phar_stub || !file_exists($this->phar_stub)) throw new RuntimeException('Для сборки нужен файл инициализации (build.phar_stub), он будет вызываться при обращении к phar');

        if (!class_exists(Phar::class, false)) {
            throw new RuntimeException("Для сборки пакета требуется расширение PHAR");
        }

        if (ini_get('phar.readonly')) {
            if (!ini_set('phar.readonly', 0)) {
                throw new RuntimeException(
                    "В конфигурации php включен параметр 'phar.readonly'! Для сборки отключите его или повторите команду с флагом: 'php -d phar.readonly=0 {command}'"
                );
            }
        }
    }

    protected function buildPhar(InputInterface $input, OutputInterface $output): void
    {
        if (!file_exists($this->output_dir) && !is_dir($this->output_dir)) {
            $output->writeln('Выходной каталог не существует. Пытаюсь создать ...');
            if (!mkdir($this->output_dir, 0777, true)) {
                throw new RuntimeException("Не удалось создать выходной каталог. Пожалуйста, проверьте разрешения.");
            }
        }

        if ($this->phar_file && file_exists($this->phar_file)) {
            $output->writeln('Удаляю старый Phar ...');
            unlink($this->phar_file);
        }
    }
}