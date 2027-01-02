<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1207 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI328U($l0 + 106)) !== 6))) { goto B7; }
$t2 = namespace\__loadI64($l0 + 40);
$l1 = (\is_int($v64 = $t2 + 1) ? $v64 : namespace\__add64($t2, 1));
$l2 = 107;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if ((($l1 === 0))) { goto B7; }
$l3 = ((namespace\__loadI32($l0 + 32)) + $l2) & 0xFFFFFFFF;
$l4 = 1;
$l2 = ($l2 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) === 1))) { goto B6; }
continue 1;
}
B7:
$l4 = 0;
B6:
return $l4;
}
}
