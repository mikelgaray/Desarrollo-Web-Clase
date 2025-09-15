declare variable $dni as xs:string external;
declare variable $username as xs:string external;
delete node 
doc("XML Challenge.xml")/gyms/users/user[dni=$dni and username=$username]