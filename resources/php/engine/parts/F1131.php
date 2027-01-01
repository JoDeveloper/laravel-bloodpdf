<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1131 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if ((($l1 >= 32))) { goto B6; }
$l2 = 1;
if (((F1130::run($l0)) & 1)) { goto B5; }
if (((namespace\__loadI328U($l0 + 102)))) { goto B6; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = namespace\__loadI64($l0 + 40);
$l4 = (\is_int($v64 = $t5 + 1) ? $v64 : namespace\__add64($t5, 1));
$l1 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 === 0))) { goto B6; }
$l2 = 1;
$t7 = namespace\__loadI32($l0 + 32);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
if (((F1131::run(($t7 + $l1) & 0xFFFFFFFF, $l3)) & 1)) { goto B5; }
continue 1;
}
B6:
$l2 = 0;
B5:
return $l2;
}
}
