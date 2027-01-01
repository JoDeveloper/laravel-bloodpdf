<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3095 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = (namespace\__loadI64($l0 + 8));
$l2 = (namespace\__loadI32($l0));
$l0 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B7; }
$t3 = namespace\__loadI32($l0);
$t4 = namespace\__loadI64($l0 + 8);
$t5 = namespace\__loadI64($l0 + 16);
namespace\f153($t3, $t4, $t5);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B7:
namespace\f85($l2);
}
}
