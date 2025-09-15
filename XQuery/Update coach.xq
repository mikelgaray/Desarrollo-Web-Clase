declare variable $dni as xs:string external;
declare variable $idCo as xs:string external;

replace value of node doc("alumnos.xml")/gym/users/user[dni=$dni]/client/coach with $idCo