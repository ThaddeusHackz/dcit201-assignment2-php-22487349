<?php
declare(strict_types=1);
// Thaddeus Tagoe | 22487349 | Question 1
class StudentRecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^[0-9]{8}$/D', $studentId)) {
            throw new InvalidArgumentException('ID must contain exactly eight digits.');
        }
        $this->setName($name);
    }
    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }
    public function getName(): string { return $this->name; }
    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode) || !is_finite($score)
            || $score < 0 || $score > 100 || isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }
    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }
    public function getCourseCount(): int { return count($this->scores); }
    public function getAverage(): float
    {
        return $this->scores === [] ? 0.0 : round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }
    public function getGrade(string $courseCode): string
    {
        $s = $this->getScore($courseCode);
        return match (true) {
            $s === null => 'N/A', $s >= 80 => 'A', $s >= 75 => 'B+', $s >= 70 => 'B',
            $s >= 65 => 'C+', $s >= 60 => 'C', $s >= 55 => 'D+', $s >= 50 => 'D',
            $s >= 45 => 'E', default => 'F',
        };
    }
}

$r = new StudentRecord('22487349', ' Thaddeus Tagoe ');
echo $r->getName(), ' | empty average: ', $r->getAverage(), PHP_EOL;
foreach ([['DCIT 201', 80], ['DCIT 202', 75.5], ['DCIT 203', 0], ['DCIT 204', 101],
          ['DCIT 201', 90], ['dcit201', 65], ['DCIT 205', -1]] as [$code, $score]) {
    echo "$code ($score): ", $r->addScore($code, $score) ? 'added' : 'rejected', PHP_EOL;
}
echo 'Courses: ', $r->getCourseCount(), ' | average: ', $r->getAverage(), PHP_EOL;
foreach (['DCIT 201', 'DCIT 202', 'DCIT 203', 'DCIT 204'] as $code) {
    echo "$code: ", $r->getScore($code) ?? 'missing', ' => ', $r->getGrade($code), PHP_EOL;
}
try { new StudentRecord('123', 'Demo'); } catch (InvalidArgumentException $e) { echo $e->getMessage(), PHP_EOL; }
try { $r->setName('   '); } catch (InvalidArgumentException $e) { echo $e->getMessage(), PHP_EOL; }
try { var_dump($r->scores); } catch (Error $e) { echo "Direct score access blocked.\n"; }
try { $r->studentId = '00000000'; } catch (Error $e) { echo "ID change blocked.\n"; }
