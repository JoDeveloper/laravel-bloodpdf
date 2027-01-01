<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1950 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B2; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
F721::run($l0);
$l0 = ($l0 + 232) & 0xFFFFFFFF;
continue 1;
}
B2:
}
}
