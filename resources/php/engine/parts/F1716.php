<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1716 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1717::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
$l3 = (namespace\__loadI328U($l6 + 8));
if ((($l3 !== 1))) { goto B5; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 112) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, 96);
$t2 = F247::run($l5, 96, 1966777873);
namespace\__copy($__bloodpdfEngineM, $t2, ($l6 + 112) & 0xFFFFFFFF, 96);
B5:
$__bloodpdfEngineG0 = ($l6 + 208) & 0xFFFFFFFF;
return (int)(($l3 === 1));
}
}
