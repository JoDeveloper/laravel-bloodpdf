<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2515 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = \unpack('q', \pack('e', $l0))[1];
$l3 = $l2 & 9223372036854775807;
if ((!namespace\__ltu64((namespace\__add64($l3, -4649438849678704640)), -285450810756694016))) { goto B5; }
$l0 = (F2879::run($l0, $l2, $l3));
goto B4;
B5:
F2880::run($l1, $l0);
$t2 = namespace\__loadF64($l1);
$t3 = namespace\__loadI64($l1 + 8);
$l0 = $t2 * (\unpack('e', \pack('q', (namespace\__add64((($t3 << (46 & 63)) & -4503599627370496), 4607182418800017408))))[1]);
B4:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}
}
