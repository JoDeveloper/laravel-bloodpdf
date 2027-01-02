<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3244 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
if ((($l2 === 0))) { goto B3; }
$l3 = ($l0 + 112) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B7; }
$t2 = namespace\__loadI32($l3);
$t3 = namespace\__loadI64($l3 + 8);
$t4 = namespace\__loadI64($l3 + 16);
F1170::run($t2, $t3, $t4);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l3 = ($l3 + 216) & 0xFFFFFFFF;
continue 1;
}
B7:
namespace\f80($l0);
B3:
}
}
