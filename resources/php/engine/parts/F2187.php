<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2187 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((namespace\__loadI328U($l1)))) { goto B8; }
$l6 = \unpack('q', \pack('e', $l2))[1];
$l7 = 1;
goto B7;
B8:
F2186::run(($l5 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l3, $l4);
$l8 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 56, $l8);
namespace\__storeI64($l5 + 48, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l5 + 40, (namespace\__loadI64($l5 + 16)));
F2179::run($l5, ($l5 + 40) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 8));
$l7 = (namespace\__loadI64($l5));
if ((($l8 <= 0))) { goto B7; }
namespace\f64(($l5 + 40) & 0xFFFFFFFF);
B7:
namespace\__storeI64($l0, $l7);
namespace\__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
