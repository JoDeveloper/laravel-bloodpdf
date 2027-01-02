<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F82 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F83::run($l5, $l0, $l2, $l3, $l4);
if ((((namespace\__loadI64($l5)) !== 0))) { goto B6; }
$l1 = (namespace\__loadF64($l0 + 24)) + $l1;
goto B5;
B6:
$t3 = namespace\__loadI64($l5 + 8);
$l1 = \unpack('e', \pack('q', $t3))[1];
B5:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l1;
}
}
