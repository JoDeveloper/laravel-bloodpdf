<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2439 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f569($l4, $l0, $l1);
if ((((namespace\__loadI64($l4)) !== 1))) { goto B6; }
$l5 = (namespace\__loadI64($l4 + 8));
$l3 = \unpack('e', \pack('q', $l5))[1];
if ((($l2 > $l3))) { goto B10; }
if ((($l3 != $l3))) { goto B10; }
if ((($l2 != $l3))) { goto B6; }
$l3 = \unpack('e', \pack('q', ($l5 & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B6;
B10:
$l3 = $l2;
B6:
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l3;
}
}
