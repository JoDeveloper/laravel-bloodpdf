<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2227 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((((int)(($l3 === 0))) === 0))) { goto B10; }
$l3 = 0;
$l2 = 0;
$l4 = 1098060;
$l6 = 0;
goto B7;
B10:
$t1 = namespace\__loadI32($l2);
F1897::run($l5, $l1, $t1, $l4);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { continue 1; }
break;
}
$l6 = (namespace\__loadI64($l5 + 24));
$l3 = (namespace\__loadI64($l5 + 16));
$l2 = (namespace\__loadI32($l5 + 12));
$l4 = (namespace\__loadI32($l5 + 8));
B7:
namespace\__storeI32($l0, $l4);
namespace\__storeI32($l0 + 4, $l2);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
