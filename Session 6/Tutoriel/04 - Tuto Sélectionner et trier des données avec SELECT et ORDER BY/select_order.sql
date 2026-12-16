USE blog_n1;
select * from article;
select id , titre , date_creation , image from article;
select id , titre , date_creation , image from article  
order by date_creation desc
limit 2;