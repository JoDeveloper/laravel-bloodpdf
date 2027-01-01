<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2176 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F886::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI328U($l2 + 8)) !== 1))) { goto B10; }
$l5 = (namespace\__loadF64($l2 + 16));
$t4 = namespace\f374(((namespace\__loadI328U($l2 + 24)) & 1) ? (namespace\__fdiv($l5, (100.0))) : $l5, 0.0, 1.0);
$l4 = \unpack('q', \pack('e', $t4))[1];
$l3 = 1;
B10:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
