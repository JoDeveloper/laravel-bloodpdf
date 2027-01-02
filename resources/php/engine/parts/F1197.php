<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1197 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F431::run($l0, $l1, $l3, 0);
$l5 = (namespace\__loadI64($l0 + 4848));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
$l6 = ($l2 & 0xFFFFFFFF);
$l7 = (namespace\__loadI32($l0 + 4840));
if ((((namespace\__loadI64($l0 + 4856)) !== 0))) { goto B21; }
namespace\__store24($l4, 0, $l5, $l7);
F1201::run($l4, $l5, $l5, 608524329);
$l7 = (namespace\__loadI32($l4));
$l2 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 4840, (namespace\__loadI64($l4 + 16)), $l2, $l7);
B21:
$l7 = ($l7 + ((($l6 * 192) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l1 + 84) & 0xFFFFFFFF)));
if (((F2431::run($l6, $l0)) & 1)) { goto B41; }
F1202::run($l7, $l1, 0.0, 0.0, $l0, $l3);
goto B13;
B41:
$t11 = namespace\__loadI32((($l1 + 88) & 0xFFFFFFFF));
F537::run($l4, $t11, ($l0 + 2192) & 0xFFFFFFFF);
$t12 = namespace\__loadI64($l0 + 2328);
$l8 = (namespace\__loadI32($l7 + 88));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B54; }
$l9 = (namespace\__loadF64($l7 + 176));
$l10 = (namespace\__loadF64($l4));
if ((($l9 < $l10))) { goto B53; }
if ((($l10 != $l10))) { goto B53; }
$l11 = $l10;
if ((($l9 != $l10))) { goto B52; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
goto B52;
B54:
namespace\f48(998666175, 37);
namespace\__trap();
B53:
$l11 = $l9;
B52:
$l12 = (namespace\__loadF64($l7 + 160));
$l9 = (namespace\__loadF64($l7 + 168));
if ((($l9 > $l10))) { goto B81; }
if ((($l10 != $l10))) { goto B81; }
if ((($l9 == $l10))) { goto B88; }
$l9 = $l10;
goto B81;
B88:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l9))[1]))))[1];
B81:
$l8 = ((namespace\__loadI32($l0 + 2320)) + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t26 = namespace\__loadF64($l8 + 56);
$t27 = namespace\__loadF64($l8 + 88);
$t28 = namespace\__loadF64($l7);
$l10 = ($l9 + $l12) + $l11;
$t29 = namespace\__loadF64($l1 + 8);
$t30 = F2435::run($l6, $l0);
F1202::run($l7, $l1, $t26 + ($t27 + $t28), ($l10 - $t29) + $t30, $l0, $l3);
F2429::run($l7, $l1, $l10, $l0);
B13:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
