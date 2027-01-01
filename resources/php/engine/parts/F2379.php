<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2379 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI328U($l0)) !== 5))) { goto B6; }
namespace\f183(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$l3 = (namespace\f196(($l2 + 8) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l2 + 8)) < 2))) { goto B5; }
namespace\f179(($l2 + 8) & 0xFFFFFFFF);
goto B5;
B6:
$l3 = (namespace\f196($l0, 6.0));
B5:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l3;
}
}
