<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1881 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l3 + 56, 1);
$l4 = $l2 * (1.18);
$l5 = (namespace\__loadF64($l1 + 32));
$t1 = namespace\__loadF64($l1 + 40);
$l6 = ($l2 * (0.38)) + ($l5 + $t1);
$l7 = ($l2 * (0.54)) + ($l6 * (0.22));
if ((($l4 < $l7))) { goto B11; }
if ((($l7 != $l7))) { goto B11; }
if ((($l4 == $l7))) { goto B22; }
$l4 = $l7;
goto B11;
B22:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B11:
F1880::run(($l3 + 8) & 0xFFFFFFFF, $l1, ($l2 * (0.08)) + $l4, 0.0);
$l8 = $l2 * (0.04);
$l7 = ($l2 * (-0.24)) - $l5;
namespace\__storeF64($l3 + 40, $l8 - $l7);
namespace\__storeF64($l3 + 48, $l8 + ($l7 + $l6));
$t5 = namespace\__loadF64($l3 + 32);
namespace\__storeF64($l3 + 32, ($l2 * (0.11)) + $t5);
$l1 = (namespace\f74(($l3 + 8) & 0xFFFFFFFF, 72, 3826916285));
namespace\__storeI64($l1 + 4, 0);
namespace\__storeI32($l1, 1098060);
namespace\__storeI64($l1 + 12, 0);
namespace\__storeI64($l1 + 20, 0);
namespace\__storeI32($l1 + 28, 0);
namespace\__storeI328($l1 + 64, 1);
namespace\__storeF64($l1 + 56, $l6);
namespace\__storeF64($l1 + 48, $l4);
namespace\__storeF64($l1 + 40, $l2);
namespace\__storeF64($l1 + 32, $l7);
$l4 = $l4 * (0.92);
$t7 = namespace\__loadF64($l3 + 32);
F1882::run(($l3 + 8) & 0xFFFFFFFF, $l4, ($l2 * (0.0325)) + $l7, $t7 - $l4, $l2 * (0.065));
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 56);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
