<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1008 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = 0;
$l6 = 0;
$l7 = 1098283;
$l3 = 0;
$t1 = ($l2 & 0xFFFFFFFF);
if ($t1 === 0) { goto B7; } elseif ($t1 === 1) { goto B15; } else { goto B7; }
B15:
$l7 = (namespace\__loadI328U((($l1 & 0xFFFFFFFF))));
$l3 = -9151314442816847872;
goto B7;
B8:
if ((((23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B25; }
F2697::run($l4, $l1, $l2);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l6 = ((int)(($l1 === 0))) & ((int)(($l2 > -6917529027641081857)));
$l5 = ($l6) ? 0 : $t4;
if ((($l2 < -6917529027641081856))) { goto B39; }
if ((!(($l5 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN)))) { goto B24; }
B39:
$l3 = ($l6) ? 0 : $l2;
$l7 = ($l6) ? 1098283 : (($l1 & 0xFFFFFFFF));
$l6 = ($l6) ? 0 : ((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF));
goto B7;
B25:
F2900::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
$l3 = (namespace\__loadI64($l4 + 40));
$l5 = (namespace\__loadI64($l4 + 32));
$l6 = (namespace\__loadI32($l4 + 28));
$l7 = (namespace\__loadI32($l4 + 24));
goto B7;
B24:
namespace\__trap();
B7:
namespace\__storeI32($l0, $l7);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
