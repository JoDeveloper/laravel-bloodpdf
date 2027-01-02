<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2982 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = (namespace\__loadI32($l0));
$l2 = ($l1 + 32) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l0 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B7; }
$t3 = namespace\__loadI32($l2);
$t4 = namespace\__loadI64($l2 + 8);
$t5 = namespace\__loadI64($l2 + 16);
F3078::run($t3, $t4, $t5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 152) & 0xFFFFFFFF;
continue 1;
}
B7:
namespace\f80($l1);
}
}
